<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('gallery_photos');
        Schema::dropIfExists('gallery_albums');

        $permissionIds = DB::table('permissions')
            ->where('guard_name', 'management')
            ->whereIn('name', $this->galleryPermissions())
            ->pluck('id');

        if (Schema::hasTable('role_has_permissions')) {
            DB::table('role_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
        }

        DB::table('permissions')->whereIn('id', $permissionIds)->delete();
    }

    public function down(): void
    {
        Schema::create('gallery_albums', function (Blueprint $table): void {
            $table->id();
            $table->string('title_en', 255);
            $table->string('title_my', 255);
            $table->text('description_en')->nullable();
            $table->text('description_my')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('gallery_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('gallery_album_id')->constrained()->cascadeOnDelete();
            $table->string('storage_path');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->string('caption_en', 1000)->nullable();
            $table->string('caption_my', 1000)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['gallery_album_id', 'sort_order']);
        });

        $now = now();
        $permissions = [
            ['name' => 'media-gallery.view', 'description' => 'View photo gallery'],
            ['name' => 'media-gallery.create', 'description' => 'Create photo albums'],
            ['name' => 'media-gallery.update', 'description' => 'Edit photo albums'],
            ['name' => 'media-gallery.publish', 'description' => 'Publish photo albums'],
            ['name' => 'media-gallery.reorder', 'description' => 'Reorder photo albums and photos'],
            ['name' => 'media-gallery.delete', 'description' => 'Delete photo albums'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert([
                ...$permission,
                'guard_name' => 'management',
                'module' => 'Media Gallery',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * @return list<string>
     */
    private function galleryPermissions(): array
    {
        return [
            'media-gallery.view',
            'media-gallery.create',
            'media-gallery.update',
            'media-gallery.publish',
            'media-gallery.reorder',
            'media-gallery.delete',
        ];
    }
};
