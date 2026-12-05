<?php

namespace App\Support;

use InvalidArgumentException;

final class YouTubeUrl
{
    private const HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
    ];

    public static function normalize(string $url): ?string
    {
        try {
            $parts = parse_url(trim($url));
            if (! is_array($parts)) {
                return null;
            }

            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            $host = strtolower((string) ($parts['host'] ?? ''));
            if (! in_array($scheme, ['http', 'https'], true) || ! in_array($host, self::HOSTS, true)) {
                return null;
            }

            if ($host === 'youtu.be') {
                $id = ltrim((string) ($parts['path'] ?? ''), '/');
                $id = explode('/', $id, 2)[0];
            } elseif ($host === 'youtube.com' || str_ends_with($host, '.youtube.com')) {
                parse_str((string) ($parts['query'] ?? ''), $query);

                if (isset($query['v']) && is_string($query['v'])) {
                    $id = $query['v'];
                } else {
                    $pathParts = array_values(array_filter(explode('/', (string) ($parts['path'] ?? ''))));
                    $id = in_array($pathParts[0] ?? null, ['embed', 'shorts', 'live'], true)
                        ? ($pathParts[1] ?? '')
                        : '';
                }
            } else {
                return null;
            }

            return self::validId($id)
                ? 'https://www.youtube.com/embed/'.rawurlencode($id)
                : null;
        } catch (InvalidArgumentException) {
            return null;
        }
    }

    private static function validId(string $id): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id);
    }
}
