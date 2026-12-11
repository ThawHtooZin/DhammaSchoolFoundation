<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MediaFileResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaFileController extends Controller
{
    public function __invoke(Request $request, MediaFileResponse $files, string $mediaType, int $mediaId, ?string $variant = null): BinaryFileResponse
    {
        abort_unless(in_array($mediaType, ['magazine', 'journal', 'cover', 'song'], true), 404);

        return $files->make($mediaType, $mediaId, $variant, $request->boolean('download'));
    }
}
