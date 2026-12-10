@php($schoolClass = $schoolClass ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div class="form-field"><label for="name_en">Class name (English)</label><input class="form-control" id="name_en" name="name_en" maxlength="80" required value="{{ old('name_en', $schoolClass?->name_en) }}">@error('name_en')<p class="text-red-700">{{ $message }}</p>@enderror</div>
    <div class="form-field"><label for="name_my">Class name (Burmese)</label><input class="form-control" id="name_my" name="name_my" maxlength="80" required value="{{ old('name_my', $schoolClass?->name_my) }}">@error('name_my')<p class="text-red-700">{{ $message }}</p>@enderror</div>
    <div class="form-field"><label for="sort_order">Display order</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $schoolClass?->sort_order ?? 0) }}"></div>
    <div class="form-field"><label class="inline-flex items-center gap-2"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $schoolClass?->is_active ?? true))> Active for new songs</label></div>
</div>
