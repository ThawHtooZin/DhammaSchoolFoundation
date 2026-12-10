<?php

namespace App\Services;

class MediaUploadLimits
{
    public function maxKilobytes(?int $featureLimitBytes = null): int
    {
        $limits = array_filter([
            $this->parse(ini_get('upload_max_filesize')),
            $this->parse(ini_get('post_max_size')),
            $featureLimitBytes,
        ], fn (?int $bytes): bool => $bytes !== null && $bytes > 0);

        return $limits === [] ? PHP_INT_MAX : max(1, (int) floor(min($limits) / 1024));
    }

    public function label(?int $featureLimitBytes = null): string
    {
        $bytes = $this->maxKilobytes($featureLimitBytes) * 1024;
        return $bytes === PHP_INT_MAX ? 'No PHP upload size limit is configured.' : 'Maximum upload size: '.number_format($bytes / 1024 / 1024, 1).' MB per file.';
    }

    private function parse(string|false $value): ?int
    {
        if ($value === false || trim($value) === '') return null;
        if (! preg_match('/^\s*(\d+(?:\.\d+)?)\s*([KMG]?)\s*$/i', $value, $matches)) return null;
        $factor = match (strtoupper($matches[2])) {
            'K' => 1024,
            'M' => 1024 ** 2,
            'G' => 1024 ** 3,
            default => 1,
        };
        return (int) floor((float) $matches[1] * $factor);
    }
}
