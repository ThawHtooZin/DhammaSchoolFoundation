@php($songTrack = $songTrack ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div class="form-field"><label for="title_en">Song title (English)</label><input class="form-control" id="title_en" name="title_en" maxlength="255" required value="{{ old('title_en', $songTrack?->title_en) }}"></div>
    <div class="form-field"><label for="title_my">Song title (Burmese)</label><input class="form-control" id="title_my" name="title_my" maxlength="255" required value="{{ old('title_my', $songTrack?->title_my) }}"></div>
    <div class="form-field"><label for="description_en">Description (English)</label><textarea class="form-control" id="description_en" name="description_en" maxlength="1000">{{ old('description_en', $songTrack?->description_en) }}</textarea></div>
    <div class="form-field"><label for="description_my">Description (Burmese)</label><textarea class="form-control" id="description_my" name="description_my" maxlength="1000">{{ old('description_my', $songTrack?->description_my) }}</textarea></div>
    <div class="form-field"><label for="sort_order">Display order</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $songTrack?->sort_order ?? 0) }}"></div>
    <div class="form-field"><label for="audio">Audio file (MP3, M4A, OGG, WAV) @if($songTrack) (replace optional) @else (required) @endif</label><input class="form-control" id="audio" name="audio" type="file" accept="audio/mpeg,audio/mp4,audio/ogg,audio/wav" @required(!$songTrack)>@error('audio')<p class="text-red-700">{{ $message }}</p>@enderror</div>
</div>
<div class="mt-5 form-field"><label class="inline-flex items-center gap-2"><input name="is_published" type="checkbox" value="1" @checked(old('is_published', $songTrack?->is_published))> Publish song</label></div>
