<?php

namespace App\Services;

use App\Models\SchoolRegisterSubmission;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

class SchoolRegisterSubmissionService
{
    public function __construct(private readonly SchoolRegisterSignatureService $signatures) {}

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{submission: SchoolRegisterSubmission, reused: bool}
     */
    public function submit(array $attributes, UploadedFile $signature, int $userId): array
    {
        $idempotencyKey = $attributes['idempotency_key'];
        unset($attributes['idempotency_key'], $attributes['signature_image']);
        $rows = $attributes['rows'];
        unset($attributes['rows']);

        $signatureHash = hash_file('sha256', $signature->getRealPath());
        $requestHash = hash('sha256', json_encode([
            'attributes' => $attributes,
            'rows' => $rows,
            'signature_hash' => $signatureHash,
        ], JSON_THROW_ON_ERROR));

        $existing = SchoolRegisterSubmission::query()->where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $this->reuseExisting($existing, $requestHash, $userId);
        }

        $signaturePath = $this->signatures->store($signature);

        try {
            $submission = DB::transaction(function () use ($attributes, $rows, $signaturePath, $idempotencyKey, $requestHash, $userId): SchoolRegisterSubmission {
                $submission = SchoolRegisterSubmission::query()->create([
                    ...$attributes,
                    'user_id' => $userId,
                    'signature_path' => $signaturePath,
                    'idempotency_key' => $idempotencyKey,
                    'request_hash' => $requestHash,
                ]);

                foreach (array_values($rows) as $index => $row) {
                    $submission->rows()->create([
                        ...$row,
                        'position' => $index + 1,
                    ]);
                }

                return $submission;
            });

            return ['submission' => $submission, 'reused' => false];
        } catch (QueryException $exception) {
            $this->signatures->deleteStored($signaturePath);
            $existing = SchoolRegisterSubmission::query()->where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return $this->reuseExisting($existing, $requestHash, $userId);
            }

            throw $exception;
        } catch (Throwable $exception) {
            $this->signatures->deleteStored($signaturePath);
            throw $exception;
        }
    }

    /** @return array{submission: SchoolRegisterSubmission, reused: bool} */
    private function reuseExisting(SchoolRegisterSubmission $submission, string $requestHash, int $userId): array
    {
        if ((int) $submission->user_id !== $userId || ! hash_equals($submission->request_hash, $requestHash)) {
            throw new ConflictHttpException('This submission key was already used for different information.');
        }

        return ['submission' => $submission, 'reused' => true];
    }
}
