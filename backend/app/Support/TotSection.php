<?php

namespace App\Support;

final class TotSection
{
    public const PRIMARY = 'primary';
    public const MIDDLE = 'middle';
    public const HIGH = 'high';

    public static function values(): array
    {
        return [self::PRIMARY, self::MIDDLE, self::HIGH];
    }

    public static function all(): array
    {
        return [
            ['value' => self::PRIMARY, 'label' => 'Primary'],
            ['value' => self::MIDDLE, 'label' => 'Middle'],
            ['value' => self::HIGH, 'label' => 'High'],
        ];
    }

    public static function label(string $value): ?string
    {
        return collect(self::all())->firstWhere('value', $value)['label'] ?? null;
    }
}
