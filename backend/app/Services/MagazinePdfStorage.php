<?php

namespace App\Services;

use App\Models\MagazineIssue;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MagazinePdfStorage
{
    public const CAPACITY_BYTES = 2 * 1024 ** 3;

    public const MAX_FILE_BYTES = 100 * 1024 ** 2;

    public function __construct(private MediaUploadLimits $limits) {}

    public function maxFileBytes(): int
    {
        return $this->limits->maxKilobytes(self::MAX_FILE_BYTES) * 1024;
    }

    public function usedBytes(?int $excludingIssueId = null): int
    {
        $files = MagazineIssue::query()
            ->whereNotNull('pdf_path')
            ->where('pdf_path', '!=', '')
            ->when($excludingIssueId !== null, fn (Builder $query) => $query->whereKeyNot($excludingIssueId))
            ->select('pdf_path')
            ->selectRaw('MAX(pdf_size) as size_bytes')
            ->groupBy('pdf_path');

        $bytes = (int) DB::query()->fromSub($files, 'pdf_files')->sum('size_bytes');
        $unknownPaths = (clone $files)->havingRaw('MAX(pdf_size) IS NULL')->pluck('pdf_path');
        $disk = Storage::disk('public');

        foreach ($unknownPaths as $path) {
            if ($disk->exists($path)) {
                $bytes += $disk->size($path);
            }
        }

        return $bytes;
    }

    public function availableBytes(?MagazineIssue $replacing = null): int
    {
        return max(0, self::CAPACITY_BYTES - $this->usedBytes($replacing?->id));
    }

    public function ensureCanStore(UploadedFile $file, ?MagazineIssue $replacing = null): void
    {
        if ((int) $file->getSize() > $this->availableBytes($replacing)) {
            throw ValidationException::withMessages([
                'pdf' => 'This PDF exceeds the remaining shared PDF storage. Remove a publication PDF or choose a smaller file.',
            ]);
        }
    }

    public function withUploadLock(Closure $callback): mixed
    {
        try {
            return Cache::lock('magazine-journal-pdf-storage', 300)->block(10, $callback);
        } catch (LockTimeoutException) {
            throw ValidationException::withMessages([
                'pdf' => 'Another PDF is being saved. Please try again shortly.',
            ]);
        }
    }
}
