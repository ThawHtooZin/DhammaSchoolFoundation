<?php

use App\Support\YouTubeUrl;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('announcements')) {
            if (Schema::hasColumn('announcements', 'image') && ! Schema::hasColumn('announcements', 'thumbnail')) {
                Schema::table('announcements', function (Blueprint $table): void {
                    $table->renameColumn('image', 'thumbnail');
                });
            } elseif (! Schema::hasColumn('announcements', 'thumbnail')) {
                Schema::table('announcements', function (Blueprint $table): void {
                    $table->string('thumbnail')->nullable();
                });
            }
        }

        if (Schema::hasTable('activities') && ! Schema::hasColumn('activities', 'thumbnail')) {
            Schema::table('activities', function (Blueprint $table): void {
                $table->string('thumbnail')->nullable();
            });
        }

        if (! Schema::hasTable('content_media')) {
            Schema::create('content_media', function (Blueprint $table): void {
                $table->id();
                $table->morphs('owner');
                $table->string('kind', 16);
                $table->string('storage_path')->nullable();
                $table->text('external_url')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->index(['owner_type', 'owner_id', 'sort_order']);
            });
        }

        foreach (DB::table('announcements')->whereNotNull('thumbnail')->get(['id', 'thumbnail']) as $row) {
            $this->createStoredMedia(
                'App\\Models\\Announcement',
                $row->id,
                (string) $row->thumbnail,
                'image',
                0,
            );
        }

        foreach (DB::table('activities')->whereNotNull('file_url')->get(['id', 'file_url', 'type']) as $row) {
            if ($row->type === 'image') {
                DB::table('activities')->where('id', $row->id)->update(['thumbnail' => $row->file_url]);
                $this->createStoredMedia(
                    'App\\Models\\Activity',
                    $row->id,
                    (string) $row->file_url,
                    'image',
                    0,
                );

                continue;
            }

            if (is_string($row->file_url) && YouTubeUrl::normalize($row->file_url) !== null) {
                $existing = DB::table('content_media')
                    ->where('owner_type', 'App\\Models\\Activity')
                    ->where('owner_id', $row->id)
                    ->where('kind', 'video')
                    ->where('external_url', $row->file_url)
                    ->exists();

                if (! $existing) DB::table('content_media')->insert([
                    'owner_type' => 'App\\Models\\Activity',
                    'owner_id' => $row->id,
                    'kind' => 'video',
                    'external_url' => $row->file_url,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('content_media') && DB::table('content_media')->exists()) {
            throw new RuntimeException('Content media records must be preserved before rolling back this migration.');
        }

        Schema::dropIfExists('content_media');
        if (Schema::hasTable('activities') && Schema::hasColumn('activities', 'thumbnail')) {
            Schema::table('activities', function (Blueprint $table): void {
                $table->dropColumn('thumbnail');
            });
        }
        if (Schema::hasTable('announcements') && Schema::hasColumn('announcements', 'thumbnail') && ! Schema::hasColumn('announcements', 'image')) {
            Schema::table('announcements', function (Blueprint $table): void {
                $table->renameColumn('thumbnail', 'image');
            });
        }
    }

    private function createStoredMedia(
        string $ownerType,
        int $ownerId,
        string $path,
        string $kind,
        int $sortOrder,
    ): void {
        $disk = Storage::disk('public');
        $exists = $disk->exists($path);

        $alreadyMigrated = DB::table('content_media')
            ->where('owner_type', $ownerType)
            ->where('owner_id', $ownerId)
            ->where('kind', $kind)
            ->where('storage_path', $path)
            ->exists();

        if ($alreadyMigrated) return;

        DB::table('content_media')->insert([
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
            'kind' => $kind,
            'storage_path' => $path,
            'mime_type' => $exists ? $disk->mimeType($path) : null,
            'file_size' => $exists ? $disk->size($path) : null,
            'sort_order' => $sortOrder,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
