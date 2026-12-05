<div class="form-grid">
    <div class="form-field full">
        <label for="activity-title">Title</label>
        <input class="form-control" id="activity-title" name="title"
            value="{{ old('title', $activity->title ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field full">
        <label for="activity-description">Description (optional)</label>
        <textarea class="form-control" id="activity-description" name="description"
            maxlength="10000">{{ old('description', $activity->description ?? '') }}</textarea>
    </div>
    <div class="form-field">
        <label for="activity-type">Media type</label>
        <select class="form-control" id="activity-type" name="type" required>
            <option value="image" @selected(old('type', $activity->type ?? 'image') === 'image')>Image</option>
            <option value="video" @selected(old('type', $activity->type ?? 'image') === 'video')>Video</option>
        </select>
    </div>
    <div class="form-field full">
        <label for="activity-image">Image file (for image activities)</label>
        <input class="form-control" id="activity-image" name="image_file" type="file" accept="image/*">
        <span class="text-muted">Optional. Images are stored on this server (max 5 MB).</span>
        @if (isset($activity) && $activity->type === 'image' && $activity->mediaUrl())
            <img src="{{ $activity->mediaUrl() }}" alt="{{ $activity->title }}"
                style="width: 160px; max-height: 160px; object-fit: contain;">
        @endif
        @if (isset($activity) && $activity->type === 'image' && $activity->file_url)
            <label>
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                Remove current image
            </label>
        @endif
    </div>
    <div class="form-field full">
        <label for="activity-video-url">External video URL (for video activities)</label>
        <input class="form-control" id="activity-video-url" name="file_url" type="url" maxlength="2048"
            value="{{ old('file_url', isset($activity) && $activity->type === 'video' ? $activity->file_url : '') }}">
        <span class="text-muted">Optional. Paste a URL from the video platform; the video itself is not uploaded here.</span>
        @if (isset($activity) && $activity->type === 'video' && $activity->mediaUrl())
            <a href="{{ $activity->mediaUrl() }}" target="_blank" rel="noopener noreferrer">Open current video URL</a>
        @endif
    </div>
</div>
