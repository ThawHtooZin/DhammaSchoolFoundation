@php
    $item = $item ?? null;
    $initialGroups = [];
    foreach (($item->options ?? []) as $groupName => $values) {
        $group = ['name' => $groupName, 'values' => []];
        foreach ($values as $valueName => $valueData) {
            $group['values'][] = ['name' => $valueName, 'thumbnail_path' => $valueData['thumbnail_path'] ?? null];
        }
        $initialGroups[] = $group;
    }
    $initialVariants = isset($item) ? $item->variants->map(fn ($variant) => [
        'option_values' => $variant->option_values,
        'price' => $variant->price,
        'stock_quantity' => $variant->stock_quantity,
        'is_default' => $variant->is_default,
        'is_active' => $variant->is_active,
        'images' => $variant->images->map(fn ($image) => ['id' => $image->id, 'url' => $images->urlFor($image->image_path, 'thumbnail')])->values()->all(),
    ])->values()->all() : [];
    $visibleVariants = $initialVariants ?: [[
        'option_values' => [],
        'price' => null,
        'stock_quantity' => 0,
        'is_default' => true,
        'is_active' => true,
        'images' => [],
    ]];
@endphp
<section class="variant-builder" data-variant-builder data-groups="{{ json_encode($initialGroups, JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-variants="{{ json_encode($initialVariants, JSON_HEX_APOS | JSON_HEX_QUOT) }}">
        <div class="variant-builder-heading">
        <div><h2>Options and variants</h2><p>Add groups such as Grade or Size. Each combination has its own price, stock, and image gallery.</p></div>
        <button class="button" type="button" data-add-group disabled>Add option group</button>
    </div>
    <p class="text-muted" data-builder-warning role="status">Interactive options are unavailable. Refresh the page to add or remove option groups.</p>
    <div class="variant-groups" data-groups-list>
        @foreach ($initialGroups as $groupIndex => $group)
            <div class="variant-group">
                <input type="hidden" name="option_groups[{{ $groupIndex }}][name]" value="{{ $group['name'] }}">
                @foreach ($group['values'] as $valueIndex => $value)
                    <input type="hidden" name="option_groups[{{ $groupIndex }}][values][{{ $valueIndex }}][name]" value="{{ $value['name'] }}">
                @endforeach
                <strong>{{ $group['name'] }}</strong>
                <span>{{ collect($group['values'])->pluck('name')->implode(', ') }}</span>
            </div>
        @endforeach
    </div>
    <div class="variant-combinations-heading">
        <h3>Product combinations</h3>
        <span data-variant-count>{{ count($visibleVariants) }} {{ count($visibleVariants) === 1 ? 'combination' : 'combinations' }}</span>
    </div>
    <div class="variant-combinations" data-variants-list>
        @foreach ($visibleVariants as $index => $variant)
            @php
                $values = $variant['option_values'] ?? [];
                $title = collect($values)->map(fn ($value, $name) => $name.': '.$value)->implode(' · ') ?: 'Default variant';
            @endphp
            <details class="variant-row" @if ($index === 0) open @endif>
                <summary>{{ $title }}</summary>
                <div class="variant-row-body">
                    @foreach ($values as $name => $value)
                        <input type="hidden" name="variants[{{ $index }}][option_values][{{ $name }}]" value="{{ $value }}">
                    @endforeach
                    <label class="form-field"><span>Price (MMK)</span><input class="form-control" name="variants[{{ $index }}][price]" type="number" min="1" step="1" value="{{ $variant['price'] }}" required></label>
                    <label class="form-field"><span>Stock</span><input class="form-control" name="variants[{{ $index }}][stock_quantity]" type="number" min="0" value="{{ $variant['stock_quantity'] }}" required></label>
                    <input type="hidden" name="variants[{{ $index }}][is_default]" value="0">
                    <label class="full"><input type="checkbox" name="variants[{{ $index }}][is_default]" value="1" @checked($variant['is_default'])> Default variant</label>
                    <input type="hidden" name="variants[{{ $index }}][is_active]" value="0">
                    <label class="full"><input type="checkbox" name="variants[{{ $index }}][is_active]" value="1" @checked($variant['is_active'])> Available for purchase</label>
                    <div class="form-field full">
                        <span>Gallery images</span>
                        <input type="hidden" name="variants[{{ $index }}][replace_images]" value="1">
                        <div class="variant-image-list">
                            @foreach ($variant['images'] as $image)
                                <label class="variant-image-chip">
                                    <input type="checkbox" checked name="variants[{{ $index }}][keep_image_ids][]" value="{{ $image['id'] }}">
                                    <img src="{{ $image['url'] }}" alt="">
                                    <span>Keep image</span>
                                </label>
                            @endforeach
                        </div>
                        <input class="form-control" type="file" name="variants[{{ $index }}][images][]" accept="image/*" multiple aria-label="Upload images for {{ $title }}">
                    </div>
                </div>
            </details>
        @endforeach
    </div>
</section>
<style>
    .variant-builder { margin-top: 24px; }
    .variant-builder-heading,.variant-combinations-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .variant-builder-heading h2,.variant-combinations-heading h3 { margin:0; color:#17231a; font-size:16px; }
    .variant-builder-heading p { margin:4px 0 0; color:#6b7280; font-size:12px; }
    .variant-groups { display:grid; gap:12px; margin:16px 0 24px; }
    .variant-group,.variant-row { border:1px solid #e2e7e3; border-radius:9px; background:#fff; }
    .variant-group { padding:14px; }
    .variant-group-top,.variant-value { display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
    .variant-group-top .form-control { max-width:340px; }
    .variant-value { margin-top:10px; }
    .variant-value .form-control { max-width:300px; }
    .variant-value input[type=file] { max-width:260px; }
    .option-button-image summary { cursor:pointer; color:#4b5563; font-size:12px; }
    .option-button-image small { display:block; color:#6b7280; }
    .variant-combinations-heading { border-top:1px solid #e5e7eb; padding-top:18px; }
    .variant-combinations { display:grid; gap:10px; margin-top:12px; }
    .variant-row summary { cursor:pointer; padding:13px 16px; font-weight:650; }
    .variant-row-body { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; border-top:1px solid #eef0ef; padding:16px; }
    .variant-row-body .full { grid-column:1/-1; }
    .variant-image-list { display:grid; gap:8px; margin:8px 0; }
    .variant-image-chip { display:flex; flex-wrap:wrap; align-items:center; gap:7px; border:1px solid #e5e7eb; border-radius:7px; padding:7px; font-size:12px; }
    .variant-image-chip img { width:56px; height:56px; object-fit:cover; border-radius:4px; }
    .variant-image-chip span { flex:1; }
    .variant-image-chip button:disabled { opacity:.4; cursor:not-allowed; }
    .variant-builder button:focus-visible,.variant-builder input:focus-visible { outline:2px solid #126b36; outline-offset:2px; }
</style>
