<?php

namespace App\Support;

final class TotMedia
{
    public static function acceptedMimeTypes(): array
    {
        return ['video/mp4', 'video/webm'];
    }

    public static function maximumUploadKilobytes(): int
    {
        return (int) env('TOT_VIDEO_MAX_KB', 102400);
    }
}
