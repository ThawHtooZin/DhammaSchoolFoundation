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
    <input type="hidden" name="type" value="{{ old('type', $activity->type ?? 'image') }}">
    <div class="form-field full">
        <label for="activity-media-files">Images and videos</label>
        <input class="form-control" id="activity-media-files" name="media_files[]" type="file" multiple
            accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm,video/quicktime">
        <span class="text-muted">Images are limited to 5 MB each. {{ app(\App\Services\ContentMediaUploadLimits::class)->videoLimitLabel() }}</span>
        <ol id="activity-new-media" class="content-media-list"></ol>
    </div>
    <div class="form-field full">
        <label for="activity-file-url">YouTube video URL (optional)</label>
        <input class="form-control" id="activity-file-url" name="file_url" type="url" maxlength="2048"
            value="{{ old('file_url', '') }}">
        <span class="text-muted">Existing YouTube attachments remain in the gallery unless removed.</span>
    </div>
    @if (isset($activity))
        <div class="form-field full">
            <span>Current attachments</span>
            @forelse ($activity->media as $attachment)
                <div class="content-media-row" style="margin-top: 12px;">
                    @if ($attachment->kind === 'image' && $attachment->url())
                        <img src="{{ $attachment->url() }}" alt="Attached image"
                            style="width: 96px; height: 72px; object-fit: cover;">
                    @elseif ($attachment->kind === 'video' && $attachment->storage_path && $attachment->url())
                        <video src="{{ $attachment->url() }}" controls preload="metadata"
                            style="width: 128px; max-height: 72px;"></video>
                    @else
                        <a href="{{ $attachment->url() }}" target="_blank" rel="noopener noreferrer">Open attached video</a>
                    @endif
                    <span>{{ $attachment->kind === 'image' ? 'Image' : 'Video' }}</span>
                    @if ($attachment->kind === 'image')
                        <label>
                            <input type="radio" name="thumbnail_selection" value="existing:{{ $attachment->id }}"
                                @checked($activity->thumbnail === $attachment->storage_path)>
                            Use as thumbnail
                        </label>
                    @endif
                    <label>
                        Order
                        <input type="number" min="0" name="media_order[existing:{{ $attachment->id }}]"
                            value="{{ old('media_order.existing:'.$attachment->id, $attachment->sort_order) }}">
                    </label>
                    <label>
                        <input type="checkbox" name="remove_media_ids[]" value="{{ $attachment->id }}"
                            @checked(in_array($attachment->id, array_map('intval', (array) old('remove_media_ids', [])), true))>
                        Remove
                    </label>
                </div>
            @empty
                <p class="text-muted">No attachments have been added.</p>
            @endforelse
            <label style="display: block; margin-top: 12px;">
                <input type="radio" name="thumbnail_selection" value=""
                    @checked(old('thumbnail_selection', $activity->thumbnail ? 'existing:'.$activity->media->firstWhere('storage_path', $activity->thumbnail)?->id : '') === '')>
                No thumbnail
            </label>
        </div>
    @else
        <div class="form-field full">
            <label>
                <input type="radio" name="thumbnail_selection" value="" checked>
                No thumbnail
            </label>
        </div>
    @endif
</div>
<script>
    (() => {
        const input = document.getElementById('activity-media-files')
        const list = document.getElementById('activity-new-media')
        if (!input || !list) return
        const objectUrls = new Set()

        input.addEventListener('change', () => {
            objectUrls.forEach((url) => URL.revokeObjectURL(url))
            objectUrls.clear()
            list.replaceChildren()
            Array.from(input.files || []).forEach((file, index) => {
                const row = document.createElement('li')
                row.className = 'content-media-row'
                const previewUrl = URL.createObjectURL(file)
                objectUrls.add(previewUrl)

                if (file.type.startsWith('image/')) {
                    const preview = document.createElement('img')
                    preview.src = previewUrl
                    preview.alt = 'New image preview'
                    preview.style.width = '96px'
                    preview.style.height = '72px'
                    preview.style.objectFit = 'cover'
                    row.append(preview)
                } else if (file.type.startsWith('video/')) {
                    const preview = document.createElement('video')
                    preview.src = previewUrl
                    preview.controls = true
                    preview.preload = 'metadata'
                    preview.style.width = '128px'
                    preview.style.maxHeight = '72px'
                    row.append(preview)
                }

                const name = document.createElement('span')
                name.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(1)} MB)`
                row.append(name)

                if (file.type.startsWith('image/')) {
                    const label = document.createElement('label')
                    const radio = document.createElement('input')
                    radio.type = 'radio'
                    radio.name = 'thumbnail_selection'
                    radio.value = `upload:${index}`
                    label.append(radio, ' Use as thumbnail')
                    row.append(label)
                }

                const orderLabel = document.createElement('label')
                orderLabel.textContent = 'Order '
                const order = document.createElement('input')
                order.type = 'number'
                order.min = '0'
                order.name = `media_order[upload:${index}]`
                order.value = String({{ isset($activity) ? $activity->media->count() : 0 }} + index)
                orderLabel.append(order)
                row.append(orderLabel)
                list.append(row)
            })
        })

        const clearThumbnail = document.querySelector('input[name="thumbnail_selection"][value=""]')
        document.querySelectorAll('input[name="remove_media_ids[]"]').forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                if (checkbox.checked && checkbox.closest('.content-media-row')
                    ?.querySelector('input[name="thumbnail_selection"]:checked')) {
                    if (clearThumbnail) clearThumbnail.checked = true
                }
            })
        })
        document.querySelectorAll('.content-media-row input[name="thumbnail_selection"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                if (radio.checked) {
                    const remove = radio.closest('.content-media-row')
                        ?.querySelector('input[name="remove_media_ids[]"]')
                    if (remove) remove.checked = false
                }
            })
        })
    })()
</script>
