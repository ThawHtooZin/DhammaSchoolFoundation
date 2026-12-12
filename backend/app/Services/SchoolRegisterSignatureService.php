<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SchoolRegisterSignatureService
{
    public function store(UploadedFile $signature): string
    {
        $path = $signature->store('school-register-signatures', 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The signature image could not be stored.');
        }

        return $path;
    }

    public function deleteStored(string $path): void
    {
        Storage::disk('local')->delete($path);
    }
}
