<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductImageController extends Controller
{
    public function __invoke(Request $request, string $sourceHash, string $variant, string $fileHash): BinaryFileResponse
    {
        $disk = Storage::disk('public');
        $path = "product-images/{$sourceHash}/{$variant}-{$fileHash}.webp";
        abort_unless($disk->exists($path), 404);

        $response = response()->file($disk->path($path), [
            'Content-Type' => 'image/webp',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setPublic();
        $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
        $response->setEtag($fileHash);
        $response->isNotModified($request);

        return $response;
    }
}
