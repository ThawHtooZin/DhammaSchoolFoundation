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
        'images' => $variant->images->map(fn ($image) => ['id' => $image->id, 'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path)])->all(),
    ])->all() : [];
@endphp
<section class="variant-builder" data-variant-builder data-groups="{{ json_encode($initialGroups, JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-variants="{{ json_encode($initialVariants, JSON_HEX_APOS | JSON_HEX_QUOT) }}">
        <div class="variant-builder-heading">
        <div><h2>Options and variants</h2><p>Add groups such as Grade or Size. Each combination has its own price, stock, and image gallery.</p></div>
        <button class="button" type="button" data-add-group>Add option group</button>
    </div>
    <div class="variant-groups" data-groups-list></div>
    <div class="variant-combinations-heading"><h3>Product combinations</h3><span data-variant-count></span></div>
    <div class="variant-combinations" data-variants-list></div>
</section>
<style>
    .variant-builder { margin-top: 24px; }
    .variant-builder-heading,.variant-combinations-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .variant-builder-heading h2,.variant-combinations-heading h3 { margin:0; color:#17231a; font-size:16px; }
    .variant-builder-heading p { margin:4px 0 0; color:#6b7280; font-size:12px; }
    .variant-groups { display:grid; gap:12px; margin:16px 0 24px; }
    .variant-group,.variant-row { border:1px solid #e2e7e3; border-radius:9px; background:#fff; }
    .variant-group { padding:14px; }
    .variant-group-top,.variant-value { display:flex; align-items:center; gap:10px; }
    .variant-group-top .form-control { max-width:340px; }
    .variant-value { margin-top:10px; }
    .variant-value .form-control { max-width:300px; }
    .variant-value input[type=file] { max-width:260px; }
    .variant-combinations-heading { border-top:1px solid #e5e7eb; padding-top:18px; }
    .variant-combinations { display:grid; gap:10px; margin-top:12px; }
    .variant-row summary { cursor:pointer; padding:13px 16px; font-weight:650; }
    .variant-row-body { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; border-top:1px solid #eef0ef; padding:16px; }
    .variant-row-body .full { grid-column:1/-1; }
    .variant-image-list { display:flex; flex-wrap:wrap; gap:8px; margin:8px 0; }
    .variant-image-chip { display:flex; align-items:center; gap:7px; border:1px solid #e5e7eb; border-radius:7px; padding:5px; font-size:11px; }
    .variant-image-chip img { width:40px; height:40px; object-fit:cover; border-radius:4px; }
    .variant-builder button:focus-visible,.variant-builder input:focus-visible { outline:2px solid #126b36; outline-offset:2px; }
</style>
