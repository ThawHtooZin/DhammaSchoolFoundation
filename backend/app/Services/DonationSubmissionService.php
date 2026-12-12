<?php

namespace App\Services;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Notifications\DonationStatusNotification;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

class DonationSubmissionService
{
    public function __construct(private readonly DonationSlipService $slips) {}

    /**
     * @param  array{donor_name: string, email: string, phone?: ?string, amount: int, payment_method_id: int, message?: ?string, language: string, idempotency_key: string}  $attributes
     * @return array{donation: Donation, reused: bool}
     */
    public function submit(array $attributes, UploadedFile $slip, User $user): array
    {
        $fileHash = hash_file('sha256', $slip->getRealPath());
        $requestHash = hash('sha256', json_encode([
            'donor_name' => $attributes['donor_name'],
            'email' => $attributes['email'],
            'phone' => $attributes['phone'] ?? null,
            'amount' => (int) $attributes['amount'],
            'payment_method_id' => (int) $attributes['payment_method_id'],
            'message' => $attributes['message'] ?? null,
            'language' => $attributes['language'],
            'file_hash' => $fileHash,
        ], JSON_THROW_ON_ERROR));

        $existingDonation = Donation::query()
            ->where('idempotency_key', $attributes['idempotency_key'])
            ->first();

        if ($existingDonation) {
            return $this->reuseExisting($existingDonation, $requestHash);
        }

        $slipPath = $this->slips->store($slip);

        try {
            $donation = DB::transaction(function () use ($attributes, $requestHash, $slipPath, $user): Donation {
                $paymentMethod = PaymentMethod::query()
                    ->whereKey($attributes['payment_method_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $paymentMethod) {
                    abort(503, __('donations.unavailable'));
                }

                return Donation::query()->create([
                    'idempotency_key' => $attributes['idempotency_key'],
                    'request_hash' => $requestHash,
                    'user_id' => $user?->id,
                    'payment_method_id' => $paymentMethod->id,
                    'donor_name' => $attributes['donor_name'],
                    'email' => $attributes['email'],
                    'phone' => $attributes['phone'] ?? null,
                    'amount' => (int) $attributes['amount'],
                    'message' => $attributes['message'] ?? null,
                    'slip_image' => $slipPath,
                    'language' => $attributes['language'],
                    'status' => DonationStatus::Pending,
                ]);
            });

            $slipUrl = URL::temporarySignedRoute(
                'certificates.donations.slip',
                now()->addDays(90),
                ['donation' => $donation->id],
            );
            $mailNotification = new DonationStatusNotification($donation, null, ['mail'], $slipUrl);
            try {
                Notification::route('mail', $donation->email)->notify($mailNotification);
            } catch (Throwable $exception) {
                report($exception);
            }
            try {
                $databaseNotification = new DonationStatusNotification($donation, null, ['database'], $slipUrl);
                Notification::sendNow($user, $databaseNotification, ['database']);
            } catch (Throwable $exception) {
                report($exception);
            }

            return ['donation' => $donation, 'reused' => false];
        } catch (QueryException $exception) {
            $this->slips->deleteStored($slipPath);
            $existingDonation = Donation::query()
                ->where('idempotency_key', $attributes['idempotency_key'])
                ->first();

            if ($existingDonation) {
                return $this->reuseExisting($existingDonation, $requestHash);
            }

            throw $exception;
        } catch (Throwable $exception) {
            $this->slips->deleteStored($slipPath);
            throw $exception;
        }
    }

    /** @return array{donation: Donation, reused: bool} */
    private function reuseExisting(Donation $donation, string $requestHash): array
    {
        if (! hash_equals($donation->request_hash, $requestHash)) {
            throw new ConflictHttpException(__('donations.idempotency_conflict'));
        }

        return ['donation' => $donation, 'reused' => true];
    }
}
