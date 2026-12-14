<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\ItemVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class StockCatalogSeeder extends Seeder
{
    private const CATEGORY_NAMES_MM = [
        'Books & Learning Materials' => 'စာအုပ်နှင့် သင်ထောက်ကူများ',
        'Certificates' => 'လက်မှတ်များ',
        'Bags' => 'အိတ်များ',
        'Badges & Pins' => 'တံဆိပ်နှင့် ရင်ထိုးများ',
        'Flags & Paper Goods' => 'အလံနှင့် စက္ကူပစ္စည်းများ',
        'Clothing & Uniforms' => 'အဝတ်အထည်နှင့် ယူနီဖောင်းများ',
        'Ceremonial & Religious Accessories' => 'အခမ်းအနားနှင့် ဘာသာရေးအသုံးအဆောင်များ',
    ];

    private const GRADE_NAMES = [
        'KG' => 'သူငယ်တန်း',
        'G1' => 'ပထမတန်း',
        'G2' => 'ဒုတိယတန်း',
        'G3' => 'တတိယတန်း',
        'G4' => 'စတုတ္ထတန်း',
        'G5' => 'ပဉ္စမတန်း',
        'G6' => 'ဆဋ္ဌမတန်း',
        'G7' => 'သတ္တမတန်း',
        'G8' => 'အဋ္ဌမတန်း',
        'G9' => 'နဝမတန်း',
    ];

    /**
     * Imports the stock-list products and their galleries into the variant catalog.
     * Set DSF_STOCK_IMAGES_PATH to override the workspace's "Images of stock list" folder.
     */
    public function run(): void
    {
        $sourceRoot = rtrim((string) (getenv('DSF_STOCK_IMAGES_PATH') ?: base_path('../../Images of stock list')), DIRECTORY_SEPARATOR);
        if (! File::isDirectory($sourceRoot)) {
            throw new RuntimeException("Stock image folder not found: {$sourceRoot}. Set DSF_STOCK_IMAGES_PATH to its location.");
        }

        foreach ($this->catalog() as $definition) {
            $this->seedProduct($sourceRoot, $definition);
        }
    }

    /** @return list<array<string, mixed>> */
    private function catalog(): array
    {
        $allGrades = array_keys(self::GRADE_NAMES);
        $schoolGrades = array_values(array_diff($allGrades, ['KG']));

        return [
            [
                'name' => 'Student Book', 'category' => 'Books & Learning Materials', 'folder' => 'Student_Book',
                'groups' => ['Grade' => $schoolGrades],
                'variants' => array_map(fn (string $grade): array => [
                    'values' => ['Grade' => $grade],
                    'price' => in_array($grade, ['G1', 'G2', 'G3', 'G4', 'G5'], true) ? 9000 : 10000,
                    'source_dirs' => ['Student_Book/'.$grade],
                    'default' => $grade === 'G1',
                ], $schoolGrades),
            ],
            [
                'name' => 'Teacher Book', 'category' => 'Books & Learning Materials', 'folder' => 'Teacher_Book',
                'groups' => ['Grade' => $allGrades],
                'variants' => array_map(fn (string $grade): array => [
                    'values' => ['Grade' => $grade],
                    'price' => match ($grade) {
                        'KG' => 8000,
                        'G1', 'G2', 'G3', 'G4', 'G5' => 10000,
                        'G6', 'G7', 'G8' => 11000,
                        'G9' => 17000,
                    },
                    'source_dirs' => ['Teacher_Book/'.$grade],
                    'default' => $grade === 'KG',
                ], $allGrades),
            ],
            [
                'name' => 'Kindergarten Learning Aids', 'category' => 'Books & Learning Materials', 'folder' => 'KG သင်ကူ',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 50000, 'source_dirs' => ['KG သင်ကူ'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Primary Learning Aids', 'category' => 'Books & Learning Materials', 'folder' => 'မူသင်ကူ',
                'groups' => ['Set' => ['Complete Set', 'Grade 1', 'Grades 2–3']],
                'variants' => [
                    ['values' => ['Set' => 'Complete Set'], 'price' => 40000, 'source_dirs' => ['မူသင်ကူ/မူသင်ကူ'], 'default' => true],
                    ['values' => ['Set' => 'Grade 1'], 'price' => 2000, 'source_dirs' => ['မူသင်ကူ/ပ-သင်ကူ'], 'default' => false],
                    ['values' => ['Set' => 'Grades 2–3'], 'price' => 1500, 'source_dirs' => ['မူသင်ကူ/ဒု-သင်ကူ', 'မူသင်ကူ/တ-သင်ကူ'], 'default' => false],
                ],
            ],
            [
                'name' => 'Large Paper Rolls', 'category' => 'Flags & Paper Goods', 'folder' => 'စာရွက်ကြီး',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 20000, 'source_dirs' => ['စာရွက်ကြီး'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Achievement Certificate', 'category' => 'Certificates', 'folder' => 'သင်ယူပြီးမြောက်ကြောင်းလက်မှတ်',
                'groups' => ['Grade' => $allGrades],
                'variants' => array_map(function (string $grade): array {
                    $folder = self::GRADE_NAMES[$grade];

                    return [
                        'values' => ['Grade' => $grade], 'price' => 500,
                        'source_dirs' => ['သင်ယူပြီးမြောက်ကြောင်းလက်မှတ်/'.$folder],
                        'default' => $grade === 'G1',
                    ];
                }, $allGrades),
            ],
            [
                'name' => 'Green DSF Tote', 'category' => 'Bags', 'folder' => 'အိတ်စိမ်း',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 1200, 'source_dirs' => ['အိတ်စိမ်း'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Plain Pin', 'category' => 'Badges & Pins', 'folder' => 'ကော်ရင်ထိုး(ရိုးရိုး)',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 800, 'source_dirs' => ['ကော်ရင်ထိုး(ရိုးရိုး)'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Gold Pressed Pin', 'category' => 'Badges & Pins', 'folder' => 'ရင်ထိုး(ရွှေဖိ)',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 1200, 'source_dirs' => ['ရင်ထိုး(ရွှေဖိ)'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Magnetic Brass Pin', 'category' => 'Badges & Pins', 'folder' => 'ကြေးရင်ထိုး(သံလိုက်)',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 4500, 'source_dirs' => ['ကြေးရင်ထိုး(သံလိုက်)'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Brass Clasp Pin', 'category' => 'Badges & Pins', 'folder' => 'ကြေးရင်ထိုး(ချိတ်)',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 3000, 'source_dirs' => ['ကြေးရင်ထိုး(ချိတ်)'], 'default' => true,
                ]],
            ],
            [
                'name' => 'DSF Flag', 'category' => 'Flags & Paper Goods', 'folder' => 'DSF အလံ',
                'groups' => ['Size' => ['Large (4 × 2 ft)', 'Medium (2 × 1 ft)', 'Small (1 × 1 ft)']],
                'variants' => [
                    ['values' => ['Size' => 'Large (4 × 2 ft)'], 'price' => 15000, 'source_dirs' => ['DSF အလံ'], 'default' => true],
                    ['values' => ['Size' => 'Medium (2 × 1 ft)'], 'price' => 10000, 'source_dirs' => ['DSF အလံ'], 'default' => false],
                    ['values' => ['Size' => 'Small (1 × 1 ft)'], 'price' => 5000, 'source_dirs' => ['DSF အလံ'], 'default' => false],
                ],
            ],
            [
                'name' => 'Shan Longyi', 'category' => 'Clothing & Uniforms', 'folder' => 'ရှမ်းကန်',
                'groups' => ['Fabric' => ['Heavy', 'Regular']],
                'variants' => [
                    ['values' => ['Fabric' => 'Heavy'], 'price' => 31000, 'source_dirs' => ['ရှမ်းကန်'], 'default' => true],
                    ['values' => ['Fabric' => 'Regular'], 'price' => 30000, 'source_dirs' => ['ရှမ်းကန်'], 'default' => false],
                ],
            ],
            [
                'name' => 'Student Long-Sleeve Uniform', 'category' => 'Clothing & Uniforms', 'folder' => 'ကျောင်းသားလက်ရှည်',
                'groups' => ['Size' => ['S', 'M', 'L', 'XL', 'XXL']],
                'variants' => array_map(fn (string $size): array => [
                    'values' => ['Size' => $size], 'price' => 9000,
                    'source_dirs' => ['ကျောင်းသားလက်ရှည်/'.$size],
                    'shared_root_dirs' => ['ကျောင်းသားလက်ရှည်'],
                    'default' => $size === 'L',
                ], ['S', 'M', 'L', 'XL', 'XXL']),
            ],
            [
                'name' => 'Girls School Blouse', 'category' => 'Clothing & Uniforms', 'folder' => 'ကျောင်းသူရင်ဖုံး',
                'groups' => ['Size' => ['S', 'M', 'L']],
                'variants' => array_map(fn (string $size): array => [
                    'values' => ['Size' => $size], 'price' => 5000,
                    'source_dirs' => ['ကျောင်းသူရင်ဖုံး/'.$size],
                    'shared_root_dirs' => ['ကျောင်းသူရင်ဖုံး'],
                    'default' => $size === 'M',
                ], ['S', 'M', 'L']),
            ],
            [
                'name' => 'Yaw Longyi', 'category' => 'Clothing & Uniforms', 'folder' => 'ယောပုဆိုး',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 16000, 'source_dirs' => ['ယောပုဆိုး'], 'default' => true,
                ]],
            ],
            [
                'name' => 'DSF T-Shirt', 'category' => 'Clothing & Uniforms', 'folder' => 'T shirt',
                'groups' => ['Size' => ['S', 'M', 'L', 'XL', 'XXL']],
                'variants' => array_map(fn (string $size): array => [
                    'values' => ['Size' => $size], 'price' => 25000,
                    'source_dirs' => ['T shirt/'.(in_array($size, ['XL', 'XXL'], true) ? 'XL & XXL' : $size)],
                    'shared_root_dirs' => ['T shirt'],
                    'default' => $size === 'M',
                ], ['S', 'M', 'L', 'XL', 'XXL']),
            ],
            [
                'name' => 'Ceremonial Sash', 'category' => 'Clothing & Uniforms', 'folder' => 'တဘက်',
                'groups' => ['Style' => ['Long', 'Ceremonial', 'Kids'], 'Size' => ['S', 'M', 'L', 'XL']],
                'variants' => $this->sashVariants(),
            ],
            [
                'name' => 'Warm Jacket', 'category' => 'Clothing & Uniforms', 'folder' => 'အနွေးထည်',
                'active' => false,
                'groups' => ['Size' => ['M', 'L', 'XL']],
                'variants' => array_map(fn (string $size): array => [
                    'values' => ['Size' => $size], 'price' => 0, 'stock_quantity' => 50, 'active' => false,
                    'source_dirs' => ['အနွေးထည်/'.$size], 'shared_root_dirs' => ['အနွေးထည်'],
                    'default' => $size === 'M',
                ], ['M', 'L', 'XL']),
            ],
            [
                'name' => 'Brown School Bag', 'category' => 'Bags', 'folder' => 'လွယ်အိတ်ညို',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 4000, 'source_dirs' => ['လွယ်အိတ်ညို'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Monk’s Fan', 'category' => 'Ceremonial & Religious Accessories', 'folder' => 'ဘုန်းကြီးယပ်တောင်',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 10000, 'source_dirs' => ['ဘုန်းကြီးယပ်တောင်'], 'default' => true,
                ]],
            ],
            [
                'name' => 'Paper Flag', 'category' => 'Flags & Paper Goods', 'folder' => 'စက္ကူအလံ',
                'groups' => [], 'variants' => [[
                    'values' => [], 'price' => 3500, 'source_dirs' => ['စက္ကူအလံ'], 'default' => true,
                ]],
            ],
        ];
    }

    /** @param array<string, mixed> $definition */
    private function seedProduct(string $sourceRoot, array $definition): void
    {
        $folder = $definition['folder'];
        if (! File::isDirectory($sourceRoot.DIRECTORY_SEPARATOR.$folder)) {
            throw new RuntimeException("Product image folder missing: {$folder}");
        }

        $optionGroups = $definition['groups'];
        $options = [];
        foreach ($optionGroups as $groupName => $values) {
            foreach ($values as $value) {
                $options[$groupName][$value] = ['thumbnail_path' => null];
            }
        }

        $existingItem = Item::query()->with('categoryRecord')->where('name', $definition['name'])->first();
        $category = $existingItem?->categoryRecord ?? Category::query()->firstOrCreate(
            ['name' => $definition['category']],
            [
                'name_mm' => self::CATEGORY_NAMES_MM[$definition['category']] ?? null,
                'is_active' => true,
                'sort_order' => 0,
            ],
        );
        if (! $category->name_mm && isset(self::CATEGORY_NAMES_MM[$definition['category']])) {
            $category->update(['name_mm' => self::CATEGORY_NAMES_MM[$definition['category']]]);
        }
        $item = Item::query()->updateOrCreate(
            ['name' => $definition['name']],
            [
                'category_id' => $category->id,
                'options' => $options === [] ? (object) [] : $options,
                'is_active' => (bool) ($definition['active'] ?? true),
            ],
        );

        $defaultDefinition = collect($definition['variants'])->first(fn (array $variant): bool => (bool) ($variant['default'] ?? false))
            ?? $definition['variants'][0];
        $defaultValues = $defaultDefinition['values'];
        ksort($defaultValues, SORT_STRING);
        $defaultSignature = hash('sha256', json_encode((object) $defaultValues, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // The variant migration backfills one empty default variant per existing item.
        // Reuse it for the chosen seed default so existing cart/order references stay valid.
        $legacyDefault = $item->variants()->where('option_signature', hash('sha256', '{}'))->where('is_default', true)->first();
        if ($legacyDefault && ! $item->variants()->where('option_signature', $defaultSignature)->exists()) {
            $legacyDefault->option_signature = $defaultSignature;
            $legacyDefault->option_values = $defaultValues === [] ? (object) [] : $defaultValues;
            $legacyDefault->save();
        }

        foreach ($definition['variants'] as $index => $variantDefinition) {
            $values = $variantDefinition['values'];
            ksort($values, SORT_STRING);
            $signature = hash('sha256', json_encode((object) $values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $variant = ItemVariant::query()->updateOrCreate(
                ['item_id' => $item->id, 'option_signature' => $signature],
                [
                    'option_values' => $values === [] ? (object) [] : $values,
                    'price' => (int) $variantDefinition['price'],
                    'stock_quantity' => (int) ($variantDefinition['stock_quantity'] ?? 50),
                    'is_default' => false,
                    'is_active' => (bool) ($variantDefinition['active'] ?? true),
                ],
            );

            $sourceImages = $this->imageFiles($sourceRoot, $variantDefinition['source_dirs'] ?? []);
            $sourceImages = [...$sourceImages, ...$this->imageFiles($sourceRoot, $variantDefinition['shared_root_dirs'] ?? [], false)];
            $sourceImages = array_values(array_unique($sourceImages));
            sort($sourceImages, SORT_STRING);
            foreach ($sourceImages as $sourceImage) {
                $path = $this->copyToPublicStorage($sourceImage);
                if ($path !== null) {
                    ItemImage::query()->firstOrCreate(
                        ['variant_id' => $variant->id, 'image_path' => $path],
                        ['alt_text' => $definition['name'].' — '.pathinfo($sourceImage, PATHINFO_FILENAME)],
                    );
                }
            }

            $firstImagePath = $variant->images()->orderBy('id')->value('image_path');
            foreach ($values as $groupName => $value) {
                if (! isset($options[$groupName][$value]) || $options[$groupName][$value]['thumbnail_path'] !== null) {
                    continue;
                }
                $options[$groupName][$value]['thumbnail_path'] = $firstImagePath;
            }
        }

        $item->variants()->update(['is_default' => false]);
        $item->variants()->where('option_signature', $defaultSignature)->update(['is_default' => true]);
        $item->options = $options === [] ? (object) [] : $options;
        $item->save();
    }

    /** @param list<string> $directories @return list<string> */
    private function imageFiles(string $sourceRoot, array $directories, bool $recursive = true): array
    {
        $files = [];
        foreach ($directories as $relativeDirectory) {
            $directory = $sourceRoot.DIRECTORY_SEPARATOR.$relativeDirectory;
            if (! File::isDirectory($directory)) {
                continue;
            }
            $candidates = $recursive ? File::allFiles($directory) : File::files($directory);
            foreach ($candidates as $file) {
                if (in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $files[] = $file->getRealPath();
                }
            }
        }

        return array_values(array_filter($files, 'is_string'));
    }

    private function copyToPublicStorage(string $sourceImage): ?string
    {
        $extension = strtolower(pathinfo($sourceImage, PATHINFO_EXTENSION));
        $hash = hash_file('sha256', $sourceImage);
        if (! is_string($hash)) {
            throw new RuntimeException("Unable to hash stock image: {$sourceImage}");
        }

        $path = "items/variants/catalog/{$hash}.{$extension}";
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            $stream = fopen($sourceImage, 'rb');
            if ($stream === false) {
                throw new RuntimeException("Unable to open stock image: {$sourceImage}");
            }
            try {
                if (! $disk->put($path, $stream)) {
                    throw new RuntimeException("Unable to store stock image: {$sourceImage}");
                }
            } finally {
                fclose($stream);
            }
        }

        return $path;
    }

    /** @return list<array<string, mixed>> */
    private function sashVariants(): array
    {
        $variants = [];
        foreach ([
            'Long' => ['price' => 7000, 'sizes' => ['S', 'M', 'L', 'XL']],
            'Ceremonial' => ['price' => 10000, 'sizes' => ['S', 'M', 'L', 'XL']],
            'Kids' => ['price' => 6000, 'sizes' => ['S', 'M', 'L']],
        ] as $style => $configuration) {
            foreach ($configuration['sizes'] as $size) {
                $variants[] = [
                    'values' => ['Style' => $style, 'Size' => $size],
                    'price' => $configuration['price'],
                    'source_dirs' => ['တဘက်'],
                    'default' => $style === 'Long' && $size === 'S',
                ];
            }
        }

        return $variants;
    }
}
