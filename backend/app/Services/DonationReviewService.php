<?php

namespace App\Services;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\ManagementAccount;
use App\Notifications\DonationStatusNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

class DonationReviewService
{
    public function __construct(private readonly DonationCertificateService $certificates) {}

    public function approve(Donation $donation, ManagementAccount $reviewer): Donation
    {
        return $this->review($donation, $reviewer, DonationStatus::Approved);
    }

    public function reject(Donation $donation, ManagementAccount $reviewer, string $reason): Donation
    {
        return $this->review($donation, $reviewer, DonationStatus::Rejected, $reason);
    }

    private function review(Donation $donation, ManagementAccount $reviewer, DonationStatus $status, ?string $reason = null): Donation
    {
        $reviewed = DB::transaction(function () use ($donation, $reviewer, $status, $reason): Donation {
            $locked = Donation::query()->lockForUpdate()->findOrFail($donation->id);
            if ($locked->status !== DonationStatus::Pending) {
                throw new ConflictHttpException(__('donations.already_reviewed'));
            }

            $locked->forceFill([
                'status' => $status,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'rejection_reason' => $status === DonationStatus::Rejected ? $reason : null,
            ])->save();

            if ($status === DonationStatus::Approved) {
                $this->certificates->issue($locked);
            }

            return $locked->load(['certificate', 'user']);
        });

        $certificateUrl = $reviewed->certificate
            ? URL::temporarySignedRoute('certificates.donations.show', now()->addDays(90), ['certificate' => $reviewed->certificate->id])
            : null;
        $certificatePreviewUrl = $reviewed->certificate
            ? URL::temporarySignedRoute('certificates.donations.show', now()->addDays(90), ['certificate' => $reviewed->certificate->id, 'embed' => 1])
            : null;
        $certificateDownloadUrl = $reviewed->certificate
            ? URL::temporarySignedRoute('certificates.donations.download', now()->addDays(90), ['certificate' => $reviewed->certificate->id])
            : null;
        $certificateDownloadUrls = [];
        if ($reviewed->certificate) {
            foreach (['my', 'en'] as $language) {
                $certificateDownloadUrls[$language] = URL::temporarySignedRoute(
                    'certificates.donations.download',
                    now()->addDays(90),
                    ['certificate' => $reviewed->certificate->id, 'language' => $language],
                );
            }
        }
        $mailNotification = new DonationStatusNotification(
            $reviewed,
            $certificateUrl,
            ['mail'],
            null,
            $certificatePreviewUrl,
            $certificateDownloadUrl,
            $certificateDownloadUrls,
        );
        try {
            Notification::route('mail', $reviewed->email)->notify($mailNotification->afterCommit());
        } catch (Throwable $exception) {
            report($exception);
        }

        if ($reviewed->user) {
            try {
                $databaseNotification = new DonationStatusNotification($reviewed, $certificateUrl, ['database'], null, $certificatePreviewUrl, $certificateDownloadUrl);
                Notification::sendNow($reviewed->user, $databaseNotification, ['database']);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $reviewed;
    }
}
