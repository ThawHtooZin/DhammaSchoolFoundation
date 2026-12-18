<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ItemVariantCatalogService
{
    public function __construct(private ProductImageOptimizationService $images) {}

    /** @param array<int, array{name: string, values: array<int, array{name: string, thumbnail?: UploadedFile|null}>}> $groups
     * @param  array<int, array{option_values: array<string, string>, price: int, stock_quantity: int, is_default: bool, is_active?: bool, images?: array<int, UploadedFile>, keep_image_ids?: array<int, int>}>  $variants
     */
    public function sync(Item $item, array $groups, array $variants): void
    {
        $groupValues = [];
        $normalizedGroupNames = [];
        foreach ($groups as $index => $group) {
            $groupName = trim($group['name'] ?? '');
            if ($groupName === '' || in_array(mb_strtolower($groupName), $normalizedGroupNames, true)) {
                throw ValidationException::withMessages(["option_groups.{$index}.name" => 'Option group names must be non-empty and unique.']);
            }
            $normalizedGroupNames[] = mb_strtolower($groupName);
            $groupValues[$groupName] = [];
            $seenValues = [];
            foreach ($group['values'] ?? [] as $valueIndex => $value) {
                $valueName = trim($value['name'] ?? '');
                if ($valueName === '' || in_array(mb_strtolower($valueName), $seenValues, true)) {
                    throw ValidationException::withMessages(["option_groups.{$index}.values.{$valueIndex}.name" => 'Option values must be non-empty and unique within each group.']);
                }
                $seenValues[] = mb_strtolower($valueName);
                $groupValues[$groupName][] = $valueName;
            }
        }

        $expected = [[]];
        foreach ($groupValues as $groupName => $values) {
            $expected = collect($expected)->flatMap(fn (array $combination) => collect($values)->map(
                fn (string $value): array => [...$combination, $groupName => $value],
            ))->values()->all();
        }
        $canonicalSignature = static function (array $values): string {
            ksort($values, SORT_STRING);

            return hash('sha256', json_encode((object) $values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        };
        $expectedSignatures = collect($expected)->map($canonicalSignature)->sort()->values()->all();
        $submittedSignatures = collect($variants)->map(function (array $variant, int $index) use ($groupValues, $canonicalSignature): string {
            $values = $variant['option_values'] ?? [];
            if (count($values) !== count($groupValues)) {
                throw ValidationException::withMessages(["variants.{$index}.option_values" => 'Every product option must be selected for each variant.']);
            }
            foreach ($values as $group => $value) {
                if (! isset($groupValues[$group]) || ! in_array($value, $groupValues[$group], true)) {
                    throw ValidationException::withMessages(["variants.{$index}.option_values" => 'A variant contains an unknown option value.']);
                }
            }

            return $canonicalSignature($values);
        })->sort()->values()->all();
        if ($expectedSignatures !== $submittedSignatures) {
            throw ValidationException::withMessages(['variants' => 'The variants must contain every unique option combination exactly once.']);
        }

        if (collect($variants)->contains(fn (array $variant): bool => array_key_exists('image_order', $variant))) {
            $savedVariants = $item->variants()->with('images')->get()->keyBy('option_signature');
            foreach ($variants as $index => $variant) {
                if (! array_key_exists('image_order', $variant)) {
                    continue;
                }

                $signature = $canonicalSignature($variant['option_values'] ?? []);
                $savedIds = $savedVariants->get($signature)?->images->pluck('id')->all() ?? [];
                $keepIds = array_map('intval', $variant['keep_image_ids'] ?? []);
                $expectedOrder = array_map(fn (int $id): string => "existing:{$id}", $keepIds);
                foreach (array_keys($variant['images'] ?? []) as $uploadIndex) {
                    $expectedOrder[] = "upload:{$uploadIndex}";
                }
                $submittedOrder = $variant['image_order'];
                sort($expectedOrder, SORT_STRING);
                sort($submittedOrder, SORT_STRING);

                if (! ($variant['replace_images'] ?? false)
                    || array_diff($keepIds, $savedIds)
                    || count($keepIds) !== count(array_unique($keepIds))
                    || $submittedOrder !== $expectedOrder) {
                    throw ValidationException::withMessages(["variants.{$index}.image_order" => 'The gallery order is invalid. Please refresh and try again.']);
                }
            }
        }

        $options = [];
        foreach ($groups as $groupIndex => $group) {
            $groupName = trim($group['name']);
            foreach ($group['values'] as $valueIndex => $value) {
                $valueName = trim($value['name']);
                $thumbnail = $value['thumbnail'] ?? null;
                $thumbnailPath = $thumbnail
                    ? $this->storeImage($thumbnail, 'items/options', "option_groups.{$groupIndex}.values.{$valueIndex}.thumbnail")
                    : ($item->options[$groupName][$valueName]['thumbnail_path'] ?? null);
                if ($thumbnail && $thumbnailPath) {
                    $this->images->registerAfterCommit($thumbnailPath);
                }
                $options[$groupName][$valueName] = ['thumbnail_path' => $thumbnailPath];
            }
        }

        $previousOptions = $item->options ?? [];
        $item->options = $options === [] ? (object) [] : $options;
        $item->save();
        $newThumbnailPaths = collect($options)->flatMap(fn (array $values) => collect($values)->pluck('thumbnail_path'))->filter()->all();
        $oldThumbnailPaths = collect($previousOptions)->flatMap(fn (array $values) => collect($values)->pluck('thumbnail_path'))->filter()->unique();
        foreach ($oldThumbnailPaths->diff($newThumbnailPaths) as $oldPath) {
            $this->deleteImageAfterCommit($oldPath);
        }

        $defaults = collect($variants)->filter(fn (array $variant): bool => (bool) ($variant['is_default'] ?? false));
        if ($defaults->count() !== 1) {
            throw ValidationException::withMessages(['variants' => 'Choose exactly one default variant.']);
        }
        if (! (bool) ($defaults->first()['is_active'] ?? true)) {
            throw ValidationException::withMessages(['variants' => 'The default variant must be available for purchase.']);
        }

        $activeSignatures = [];
        $defaultSignature = null;
        foreach ($variants as $index => $data) {
            $values = $data['option_values'] ?? [];
            ksort($values);
            $signature = hash('sha256', json_encode((object) $values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $activeSignatures[] = $signature;
            if ((bool) ($data['is_default'] ?? false)) {
                $defaultSignature = $signature;
            }
            $variant = ItemVariant::query()->firstOrNew(['item_id' => $item->id, 'option_signature' => $signature]);
            $variant->fill([
                'option_values' => $values === [] ? (object) [] : $values,
                'price' => (int) $data['price'],
                'stock_quantity' => (int) $data['stock_quantity'],
                'is_default' => (bool) ($data['is_default'] ?? false),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ])->save();

            if ((bool) ($data['replace_images'] ?? false)) {
                $keepIds = array_map('intval', $data['keep_image_ids'] ?? []);
                $removed = $variant->images()->whereNotIn('id', $keepIds)->get();
                foreach ($removed as $image) {
                    $this->deleteImageAfterCommit($image->image_path);
                    $image->delete();
                }
            }
            $positions = isset($data['image_order']) ? array_flip($data['image_order']) : null;
            if ($positions !== null) {
                foreach ($data['keep_image_ids'] ?? [] as $id) {
                    $variant->images()->whereKey($id)->update(['sort_order' => $positions["existing:{$id}"]]);
                }
            }
            $nextPosition = ((int) ($variant->images()->max('sort_order') ?? -1)) + 1;
            foreach ($data['images'] ?? [] as $uploadIndex => $image) {
                $path = $this->storeImage($image, 'items/variants', "variants.{$index}.images.{$uploadIndex}");
                $variant->images()->create([
                    'image_path' => $path,
                    'alt_text' => $item->name,
                    'sort_order' => $positions["upload:{$uploadIndex}"] ?? $nextPosition++,
                ]);
                $this->images->registerAfterCommit($path);
            }
        }

        $removedVariants = $item->variants()->whereNotIn('option_signature', $activeSignatures)->get();
        foreach ($removedVariants as $variant) {
            if ($variant->cartItems()->exists() || $variant->orderItems()->exists()) {
                $variant->update(['is_active' => false, 'is_default' => false]);

                continue;
            }
            foreach ($variant->images as $image) {
                $this->deleteImageAfterCommit($image->image_path);
            }
            $variant->delete();
        }

        DB::transaction(function () use ($item, $defaultSignature): void {
            $item->variants()->update(['is_default' => false]);
            $item->variants()->where('option_signature', $defaultSignature)->update(['is_default' => true]);
        });
    }

    private function storeImage(UploadedFile $image, string $directory, string $field): string
    {
        try {
            $path = $image->store($directory, 'public');
        } catch (Throwable $exception) {
            report($exception);
            $path = false;
        }

        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages([
                $field => 'The server could not save this image. Check the public storage permissions and available disk space, then try again.',
            ]);
        }

        DB::afterRollBack(fn () => Storage::disk('public')->delete($path));

        return $path;
    }

    private function deleteImageAfterCommit(string $path): void
    {
        DB::afterCommit(fn () => Storage::disk('public')->delete($path));
    }
}
