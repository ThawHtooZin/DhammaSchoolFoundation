@extends('admin.layouts.app')
@section('title','Create ToT Lesson')
@section('page-title', ucfirst($collection).' Video Lessons')
@section('content')
<div class="page-heading"><div><h1>Create ToT Lesson</h1><p>Add a lesson and choose uploaded video or YouTube.</p></div></div>
<section class="card card-body">
<form method="POST" action="{{ route('admin.tot.lessons.store',['collection'=>$collection]) }}" enctype="multipart/form-data">
@csrf
<input type="hidden" name="collection" value="{{ $collection }}">
@php($selectedMediaType = old('media_type', 'video_upload'))
<div class="form-grid">
<div class="form-field"><label for="tot_grade_id">Grade</label><select class="form-control" id="tot_grade_id" name="tot_grade_id" required><option value="">Select grade</option>@foreach($grades as $grade)<option value="{{ $grade->id }}" @selected((string)$selectedGrade === (string)$grade->id)>{{ $grade->title }}</option>@endforeach</select></div>
<div class="form-field"><label for="lesson_number">Lesson number</label><input class="form-control" id="lesson_number" name="lesson_number" type="number" min="1" value="{{ old('lesson_number') }}" required></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description') }}</textarea></div>
<div class="form-field"><label for="media_type">Media type</label><select class="form-control" id="media_type" name="media_type" required><option value="video_upload" @selected($selectedMediaType==='video_upload')>Upload video</option><option value="youtube" @selected($selectedMediaType==='youtube')>YouTube URL</option></select></div>
<div class="form-field" data-media-field="video_upload" data-requires-video="true" @if($selectedMediaType !== 'video_upload') hidden @endif><label for="video_file">Video file</label><input class="form-control" id="video_file" name="video_file" type="file" accept="video/mp4,video/webm" @disabled($selectedMediaType !== 'video_upload')></div>
<div class="form-field full" data-media-field="youtube" @if($selectedMediaType !== 'youtube') hidden @endif><label for="youtube_url">YouTube URL</label><input class="form-control" id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." @required($selectedMediaType === 'youtube') @disabled($selectedMediaType !== 'youtube')></div>
<div class="form-field"><label for="duration_seconds">Duration seconds</label><input class="form-control" id="duration_seconds" name="duration_seconds" type="number" min="0" value="{{ old('duration_seconds') }}"></div>
<div class="form-field"><label for="sort_order">Sort order</label><input class="form-control" id="sort_order" name="sort_order" type="number" value="{{ old('sort_order',0) }}"></div>
<div class="form-field"><label>Publication</label><label><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',1))> Published</label></div>
</div>
<div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Create Lesson</button><a class="button" href="{{ route('admin.tot.lessons.index',['collection'=>$collection]) }}">Cancel</a></div>
</form>
</section>
@endsection
@push('scripts')
<script>
(() => {
    const selector = document.getElementById('media_type');
    const mediaFields = document.querySelectorAll('[data-media-field]');

    const updateMediaFields = () => mediaFields.forEach((field) => {
        const active = field.dataset.mediaField === selector.value;
        field.hidden = !active;
        const input = field.querySelector('input');
        input.disabled = !active;
        input.required = active && (input.type === 'url' || field.dataset.requiresVideo === 'true');
    });

    selector.addEventListener('change', updateMediaFields);
    updateMediaFields();
})();
</script>
@endpush
