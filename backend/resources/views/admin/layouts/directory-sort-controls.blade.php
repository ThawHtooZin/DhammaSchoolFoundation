<input type="hidden" name="ids[]" value="{{ $item->id }}" form="{{ $formId }}">
<div class="directory-sort-controls">
    <button type="button" class="directory-handle" draggable="true" data-sort-handle aria-label="Drag {{ $item->name }} to reorder" title="Drag to reorder">⠿</button>
    <button type="button" class="button" data-sort-up aria-label="Move {{ $item->name }} up" title="Move up">↑</button>
    <button type="button" class="button" data-sort-down aria-label="Move {{ $item->name }} down" title="Move down">↓</button>
</div>
