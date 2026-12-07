<?php

namespace App\Services;

final class ContentMediaUploadLimits
{
    private const UNLIMITED_FALLBACK_BYTES = PHP_INT_MAX;

    public function videoMaxBytes(): int
    {
        $limits = array_filter([
            $this->parseIniBytes(ini_get('upload_max_filesize')),
            $this->parseIniBytes(ini_get('post_max_size')),
        ], fn (?int $bytes): bool => $bytes !== null && $bytes > 0);

        return $limits === [] ? self::UNLIMITED_FALLBACK_BYTES : min($limits);
    }

    public function videoMaxKilobytes(): int
    {
        return $this->videoMaxBytes() === self::UNLIMITED_FALLBACK_BYTES
            ? PHP_INT_MAX
            : max(1, (int) floor($this->videoMaxBytes() / 1024));
    }

    public function videoLimitLabel(): string
    {
        $bytes = $this->videoMaxBytes();
        $postLimit = $this->parseIniBytes(ini_get('post_max_size'));
        $perVideoLimit = $bytes === self::UNLIMITED_FALLBACK_BYTES
            ? 'No PHP per-video upload limit is configured.'
            : 'Videos: up to '.number_format($bytes / 1024 / 1024, 1).' MB each.';

        return $postLimit !== null && $postLimit > 0
            ? $perVideoLimit.' Total form request limit: '.number_format($postLimit / 1024 / 1024, 1).' MB.'
            : $perVideoLimit;
    }

    private function parseIniBytes(string|false $value): ?int
    {
        if ($value === false || trim($value) === '') {
            return null;
        }

        if (! preg_match('/^\s*(\d+(?:\.\d+)?)\s*([KMG]?)\s*$/i', $value, $matches)) {
            return null;
        }

        $suffix = strtoupper($matches[2]);
        $multiplier = match ($suffix) {
            'K' => 1024,
            'M' => 1024 ** 2,
            'G' => 1024 ** 3,
            default => 1,
        };

        return (int) floor((float) $matches[1] * $multiplier);
    }
}
