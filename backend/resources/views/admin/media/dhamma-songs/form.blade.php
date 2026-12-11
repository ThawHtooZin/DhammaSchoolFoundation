@php($songTrack = $songTrack ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div class="form-field"><label for="title_en">Song title</label><input class="form-control" id="title_en" name="title_en" maxlength="255" required value="{{ old('title_en', $songTrack?->title_en) }}"></div>
    <div class="form-field"><label for="youtube_url">YouTube URL</label><input class="form-control" id="youtube_url" name="youtube_url" type="url" maxlength="255" required placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_url', $songTrack?->youtube_url) }}">@error('youtube_url')<p class="text-red-700">{{ $message }}</p>@enderror</div>
    <div class="form-field md:col-span-2"><label for="description_en">Description</label><textarea class="form-control" id="description_en" name="description_en" maxlength="1000">{{ old('description_en', $songTrack?->description_en) }}</textarea></div>
    <div class="form-field"><label for="sort_order">Display order</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $songTrack?->sort_order ?? 0) }}"></div>
</div>
<div class="mt-5 form-field"><label class="inline-flex items-center gap-2"><input name="is_published" type="checkbox" value="1" @checked(old('is_published', $songTrack?->is_published))> Publish song</label></div>
