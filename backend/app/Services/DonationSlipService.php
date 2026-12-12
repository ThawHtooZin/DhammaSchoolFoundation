<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationSlipService
{
    public function store(UploadedFile $slip): string
    {
        $path = $slip->store('donation-slips', 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The donation slip could not be stored.');
        }

        return $path;
    }

    public function deleteStored(string $path): void
    {
        Storage::disk('local')->delete($path);
    }

    public function response(Donation $donation): StreamedResponse
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($donation->slip_image)) {
            abort(404);
        }

        return $disk->response($donation->slip_image);
    }
}
