@php($issue = $issue ?? null)
@php($isJournalSelected = (bool) old('is_journal', $issue?->is_journal ?? ($isJournal ?? false)))
<div class="grid gap-5 md:grid-cols-2">
    <div class="form-field"><label for="title_en">Title</label><input class="form-control" id="title_en" name="title_en" maxlength="255" required value="{{ old('title_en', $issue?->title_en) }}">@error('title_en')<p class="text-red-700">{{ $message }}</p>@enderror</div>
    <div class="form-field"><label for="summary_en">Summary</label><textarea class="form-control" id="summary_en" name="summary_en" maxlength="2000">{{ old('summary_en', $issue?->summary_en) }}</textarea></div>
    <div class="form-field"><label for="publication_date">Publication date</label><input class="form-control" id="publication_date" name="publication_date" type="date" required value="{{ old('publication_date', $issue?->publication_date?->format('Y-m-d')) }}"></div>
    <div class="form-field"><label for="sort_order">Display order</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $issue?->sort_order ?? 0) }}"></div>
    <div class="form-field">
        <label for="pdf">Publication PDF @if($issue?->pdf_path) (replace optional) @else (required to publish) @endif</label>
        <input class="form-control" id="pdf" name="pdf" type="file" accept="application/pdf,.pdf"
            data-pdf-upload data-max-bytes="{{ $pdfMaxBytes }}" data-available-bytes="{{ $pdfAvailableBytes }}"
            aria-describedby="pdf-help pdf-validation">
        <p class="text-muted" id="pdf-help">Maximum {{ number_format($pdfMaxBytes / 1024 / 1024, 1) }} MB per PDF.
            {{ number_format($pdfAvailableBytes / 1024 / 1024, 1) }} MB available for this upload.</p>
        <p id="pdf-validation" role="status" aria-live="polite"></p>
        @if($issue?->pdf_path)<p class="text-muted">Current PDF: {{ number_format($issue->pdf_size / 1024 / 1024, 1) }} MB</p>@endif
        @error('pdf')<p class="text-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-field"><label for="cover">Cover image (optional, JPEG/PNG/WebP; max 5 MB)</label><input class="form-control" id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp">@error('cover')<p class="text-red-700">{{ $message }}</p>@enderror</div>
</div>
<div class="mt-5 form-field"><label class="inline-flex items-center gap-2"><input name="is_published" type="checkbox" value="1" @checked(old('is_published', $issue?->is_published))> Publish issue</label>@error('is_published')<p class="text-red-700">{{ $message }}</p>@enderror</div>
<div class="mt-5 form-field"><label for="is_journal">Publication type</label><select class="form-control" id="is_journal" name="is_journal"><option value="0" @selected(! $isJournalSelected)>Magazine</option><option value="1" @selected($isJournalSelected)>Journal</option></select>@error('is_journal')<p class="text-red-700">{{ $message }}</p>@enderror</div>
<div class="publication-upload-progress mt-5" data-publication-progress hidden>
    <div class="publication-upload-heading">
        <span class="publication-upload-spinner" aria-hidden="true"></span>
        <span data-upload-status role="status" aria-live="polite"></span>
        <span class="publication-upload-percentage" data-upload-percentage aria-hidden="true"></span>
    </div>
    <progress max="100" value="0" aria-label="File upload progress" data-upload-bar></progress>
</div>
<div class="publication-upload-errors mt-5" data-publication-errors role="alert" tabindex="-1" hidden></div>
