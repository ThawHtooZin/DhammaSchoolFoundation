<div class="form-grid">
    <div class="form-field full">
        <label for="announcement-title">Title</label>
        <input class="form-control" id="announcement-title" name="title"
            value="{{ old('title', $announcement->title ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field full">
        <label for="announcement-content">Content</label>
        <textarea class="form-control" id="announcement-content" name="content" maxlength="20000"
            required>{{ old('content', $announcement->content ?? '') }}</textarea>
    </div>
    <div class="form-field">
        <label for="announcement-status">Status</label>
        <select class="form-control" id="announcement-status" name="status" required>
            <option value="">Choose status</option>
            <option value="1" @selected((string) old('status', isset($announcement) ? (int) $announcement->status : '') === '1')>Active</option>
            <option value="0" @selected((string) old('status', isset($announcement) ? (int) $announcement->status : '') === '0')>Inactive</option>
        </select>
    </div>
    <div class="form-field">
        <label for="announcement-publish-at">Publish at (optional)</label>
        <input class="form-control" id="announcement-publish-at" name="publish_at" type="datetime-local"
            value="{{ old('publish_at', isset($announcement) ? $announcement->publish_at?->format('Y-m-d\TH:i') : '') }}">
    </div>
    <div class="form-field full">
        <label for="announcement-image">Image (optional, max 5 MB)</label>
        <input class="form-control" id="announcement-image" name="image" type="file" accept="image/*">
        @if (isset($announcement) && $announcement->imageUrl())
            <img src="{{ $announcement->imageUrl() }}" alt="{{ $announcement->title }}"
                style="width: 160px; max-height: 160px; object-fit: contain;">
        @endif
        @if (isset($announcement) && $announcement->image)
            <label>
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                Remove current image
            </label>
        @endif
    </div>
</div>
