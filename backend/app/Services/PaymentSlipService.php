<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentSlipService
{
    public function store(UploadedFile $slip): string
    {
        $path = $slip->store('payment-slips', 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The payment slip could not be stored.');
        }

        return $path;
    }

    public function deleteStored(string $path): void
    {
        if (! Storage::disk('local')->delete($path)) {
            throw new RuntimeException('The temporary payment slip could not be removed.');
        }
    }

    public function response(Payment $payment): StreamedResponse
    {
        $disk = Storage::disk('local');
        $path = $payment->slip_image;

        if (! $disk->exists($path)) {
            abort(404);
        }

        return $disk->response($path);
    }
}
