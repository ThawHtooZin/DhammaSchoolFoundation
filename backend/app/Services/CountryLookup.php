<?php

namespace App\Services;

class CountryLookup
{
    public const RECORD_BYTES = 99;

    public static function addressKey(string $address): ?string
    {
        $packed = @inet_pton($address);

        if ($packed === false) {
            return null;
        }

        return chr(strlen($packed) === 4 ? 4 : 6).str_pad($packed, 16, "\0", STR_PAD_LEFT);
    }

    public function isAvailable(): bool
    {
        $path = config('traffic.country_index');

        return is_file($path) && is_readable($path) && filesize($path) >= self::RECORD_BYTES
            && filesize($path) % self::RECORD_BYTES === 0;
    }

    /** @return array{code: string, name: string}|null */
    public function find(string $address): ?array
    {
        $key = self::addressKey($address);
        $path = config('traffic.country_index');

        if ($key === null || ! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $file = @fopen($path, 'rb');
        if ($file === false) {
            return null;
        }

        try {
            $size = fstat($file)['size'] ?? 0;
            if ($size % self::RECORD_BYTES !== 0) {
                return null;
            }

            $low = 0;
            $high = intdiv($size, self::RECORD_BYTES) - 1;
            while ($low <= $high) {
                $middle = intdiv($low + $high, 2);
                if (fseek($file, $middle * self::RECORD_BYTES) !== 0) {
                    return null;
                }
                $record = fread($file, self::RECORD_BYTES);
                if ($record === false || strlen($record) !== self::RECORD_BYTES) {
                    return null;
                }

                $start = substr($record, 0, 17);
                $end = $record[0].substr($record, 17, 16);
                if (strcmp($key, $start) < 0) {
                    $high = $middle - 1;
                } elseif (strcmp($key, $end) > 0) {
                    $low = $middle + 1;
                } else {
                    $name = rtrim(substr($record, 35, 64), "\0");

                    return $name === 'Unknown' ? null : ['code' => substr($record, 33, 2), 'name' => $name];
                }
            }

            return null;
        } finally {
            fclose($file);
        }
    }
}
