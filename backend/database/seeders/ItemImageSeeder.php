<?php

namespace Database\Seeders;

use App\Models\ItemImage;
use App\Models\ItemVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ItemImageSeeder extends Seeder
{
    // Seed media from database/seeders/data/item-galleries/{variant_id}/.
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedRoot = database_path('seeders/data/item-galleries');
        if (! File::isDirectory($seedRoot)) {
            return;
        }

        foreach (File::directories($seedRoot) as $variantDirectory) {
            $variant = ItemVariant::query()->find(basename($variantDirectory));
            if (! $variant) {
                continue;
            }

            foreach (File::files($variantDirectory) as $file) {
                if (! in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }

                $path = Storage::disk('public')->putFileAs(
                    'items/variants/'.$variant->id,
                    $file,
                    $file->getFilename(),
                );
                if (is_string($path)) {
                    ItemImage::query()->firstOrCreate(
                        ['variant_id' => $variant->id, 'image_path' => $path],
                        ['alt_text' => pathinfo($file->getFilename(), PATHINFO_FILENAME)],
                    );
                }
            }
        }
    }
}
