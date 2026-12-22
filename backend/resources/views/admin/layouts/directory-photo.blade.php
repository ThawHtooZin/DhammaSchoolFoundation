<div class="form-field" data-directory-photo>
    <label for="photo">Photo</label>
    <img data-photo-preview class="directory-photo-preview" alt="Photo preview"
        @if($record->photo_path) src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->photo_path) }}" @else hidden @endif
        data-original-src="{{ $record->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->photo_path) : '' }}">
    <input class="form-control" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help photo-error">
    <small id="photo-help" class="text-muted">JPEG, PNG or WebP, up to 5 MB. A new photo replaces the current one.</small>
    <small id="photo-error" class="text-error" data-photo-error role="status"></small>
    @if($record->photo_path)
        <label><input type="checkbox" name="remove_photo" value="1" data-remove-photo> Remove current photo</label>
    @endif
    @error('photo')<p class="text-error">{{ $message }}</p>@enderror
</div>
