<?php

namespace App\Services;

use GdImage;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductImageProcessor
{
    public const RECIPE_VERSION = 1;

    private const MAX_SOURCE_BYTES = 20 * 1024 * 1024;

    private const MAX_SOURCE_PIXELS = 32_000_000;

    private const SIZES = [
        'thumbnail' => ['edge' => 320, 'bytes' => 80 * 1024],
        'display' => ['edge' => 960, 'bytes' => 250 * 1024],
        'zoom' => ['edge' => 1600, 'bytes' => 500 * 1024],
    ];

    public function sourceHash(string $path): string
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($path) || $disk->size($path) > self::MAX_SOURCE_BYTES) {
            throw new RuntimeException('The source image is missing or exceeds the processing limit.');
        }

        $stream = $disk->readStream($path);
        if (! is_resource($stream)) {
            throw new RuntimeException('The source image could not be read.');
        }

        try {
            $hash = hash_init('sha256');
            hash_update_stream($hash, $stream);

            return hash_final($hash);
        } finally {
            fclose($stream);
        }
    }

    /** @return array<string, array{path: string, width: int, height: int, bytes: int}> */
    public function process(string $path, string $sourceHash): array
    {
        if (! function_exists('imagewebp') || ! (gd_info()['WebP Support'] ?? false)) {
            throw new RuntimeException('PHP GD with WebP support is required.');
        }

        $disk = Storage::disk('public');
        $bytes = $disk->get($path);
        if (! is_string($bytes) || strlen($bytes) > self::MAX_SOURCE_BYTES || hash('sha256', $bytes) !== $sourceHash) {
            throw new RuntimeException('The source image changed or could not be read.');
        }

        $info = @getimagesizefromstring($bytes);
        if (! $info || ! in_array($info['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp', 'image/x-ms-bmp'], true)) {
            throw new RuntimeException('Only JPEG, PNG, WebP, GIF and BMP still images can be processed.');
        }
        if ($info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_SOURCE_PIXELS) {
            throw new RuntimeException('The source image exceeds the 32 megapixel processing limit.');
        }
        if ($this->isAnimated($bytes, $info['mime'])) {
            throw new RuntimeException('Animated images are kept unchanged.');
        }

        $orientation = 1;
        if ($info['mime'] === 'image/jpeg') {
            if (! function_exists('exif_read_data')) {
                throw new RuntimeException('PHP EXIF support is required to process JPEG orientation.');
            }
            $exif = @exif_read_data($disk->path($path));
            $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
        }

        $memoryLimit = ini_parse_quantity((string) ini_get('memory_limit'));
        $estimatedMemory = memory_get_usage(true) + ($info[0] * $info[1] * (in_array($orientation, [2, 3, 4, 5, 6, 7, 8], true) ? 8 : 5)) + 24 * 1024 * 1024;
        if ($memoryLimit > 0 && $estimatedMemory > $memoryLimit) {
            throw new RuntimeException('The image needs a higher PHP memory limit for safe processing.');
        }

        $image = @imagecreatefromstring($bytes);
        unset($bytes);
        if (! $image instanceof GdImage) {
            throw new RuntimeException('The source image could not be decoded.');
        }
        $image = $this->orient($image, $orientation);

        $variants = [];
        foreach (self::SIZES as $name => $size) {
            [$encoded, $width, $height] = $this->encode($image, $size['edge'], $size['bytes']);
            $fileHash = hash('sha256', $encoded);
            $outputPath = "product-images/{$sourceHash}/{$name}-{$fileHash}.webp";
            if (! $disk->put($outputPath, $encoded)) {
                throw new RuntimeException('The optimized image could not be stored.');
            }
            $variants[$name] = [
                'path' => $outputPath,
                'width' => $width,
                'height' => $height,
                'bytes' => strlen($encoded),
            ];
        }

        return $variants;
    }

    private function isAnimated(string $bytes, string $mime): bool
    {
        if ($mime === 'image/gif') {
            return $this->isAnimatedGif($bytes);
        }
        if ($mime === 'image/webp') {
            return strlen($bytes) > 20 && substr($bytes, 12, 4) === 'VP8X' && (ord($bytes[20]) & 2) !== 0;
        }
        if ($mime !== 'image/png') {
            return false;
        }

        $offset = 8;
        $length = strlen($bytes);
        while ($offset + 12 <= $length) {
            $chunkLength = unpack('N', substr($bytes, $offset, 4))[1];
            if (substr($bytes, $offset + 4, 4) === 'acTL') {
                return true;
            }
            $offset += 12 + $chunkLength;
        }

        return false;
    }

    private function isAnimatedGif(string $bytes): bool
    {
        $length = strlen($bytes);
        if ($length < 13) {
            return false;
        }

        $packed = ord($bytes[10]);
        $offset = 13 + (($packed & 0x80) ? 3 * (1 << (($packed & 7) + 1)) : 0);
        $frames = 0;
        while ($offset < $length) {
            $marker = ord($bytes[$offset]);
            if ($marker === 0x3B) {
                return false;
            }
            if ($marker === 0x21) {
                $offset = $this->skipGifBlocks($bytes, $offset + 2);
            } elseif ($marker === 0x2C && $offset + 10 <= $length) {
                if (++$frames > 1) {
                    return true;
                }
                $packed = ord($bytes[$offset + 9]);
                $offset += 10 + (($packed & 0x80) ? 3 * (1 << (($packed & 7) + 1)) : 0);
                $offset = $this->skipGifBlocks($bytes, $offset + 1);
            } else {
                return false;
            }
        }

        return false;
    }

    private function skipGifBlocks(string $bytes, int $offset): int
    {
        $length = strlen($bytes);
        while ($offset < $length) {
            $size = ord($bytes[$offset++]);
            if ($size === 0) {
                break;
            }
            $offset += $size;
        }

        return $offset;
    }

    private function orient(GdImage $image, int $orientation): GdImage
    {
        if (in_array($orientation, [2, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        } elseif ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);
        }

        $angle = match ($orientation) {
            3 => 180,
            5, 8 => 90,
            6, 7 => -90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);
        if (! $rotated instanceof GdImage) {
            throw new RuntimeException('The source image could not be rotated.');
        }

        return $rotated;
    }

    /** @return array{string, int, int} */
    private function encode(GdImage $image, int $edge, int $maxBytes): array
    {
        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);
        $scale = min(1, $edge / max($sourceWidth, $sourceHeight));

        for ($attempt = 0; $attempt < 9; $attempt++, $scale *= 0.85) {
            $width = max(1, (int) round($sourceWidth * $scale));
            $height = max(1, (int) round($sourceHeight * $scale));
            $canvas = imagecreatetruecolor($width, $height);
            if (! $canvas instanceof GdImage) {
                throw new RuntimeException('The image canvas could not be created.');
            }
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            if (! imagecopyresampled($canvas, $image, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight)) {
                throw new RuntimeException('The image could not be resized.');
            }

            foreach ([82, 74, 66, 62] as $quality) {
                ob_start();
                try {
                    $success = imagewebp($canvas, null, $quality);
                } finally {
                    $encoded = ob_get_clean();
                }
                if ($success && is_string($encoded) && strlen($encoded) >= 12 && substr($encoded, 8, 4) === 'WEBP' && strlen($encoded) <= $maxBytes) {
                    return [$encoded, $width, $height];
                }
            }
            unset($canvas);
        }

        throw new RuntimeException('The image could not meet the configured size limit.');
    }
}
