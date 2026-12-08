@extends('admin.layouts.app')
@section('title','Edit ToT Lesson')
@section('page-title', ucfirst($collection).' Video Lessons')
@section('content')
<div class="page-heading"><div><h1>Edit {{ $lesson->title }}</h1></div></div>
<section class="card card-body">
<form method="POST" action="{{ route('admin.tot.lessons.update',['lesson'=>$lesson,'collection'=>$collection]) }}" enctype="multipart/form-data">
@csrf @method('PATCH')
<input type="hidden" name="collection" value="{{ $collection }}">
@php($selectedMediaType = old('media_type', $lesson->media_type))
<div class="form-grid">
<div class="form-field"><label for="tot_grade_id">Grade</label><select class="form-control" id="tot_grade_id" name="tot_grade_id" required>@foreach($grades as $grade)<option value="{{ $grade->id }}" @selected(old('tot_grade_id',$lesson->tot_grade_id)===$grade->id)>{{ $grade->title }}</option>@endforeach</select></div>
<div class="form-field"><label for="lesson_number">Lesson number</label><input class="form-control" id="lesson_number" name="lesson_number" type="number" min="1" value="{{ old('lesson_number',$lesson->lesson_number) }}" required></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title',$lesson->title) }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description',$lesson->description) }}</textarea></div>
<div class="form-field"><label for="media_type">Media type</label><select class="form-control" id="media_type" name="media_type" required><option value="video_upload" @selected($selectedMediaType==='video_upload')>Upload video</option><option value="youtube" @selected($selectedMediaType==='youtube')>YouTube URL</option></select></div>
<div class="form-field" data-media-field="video_upload" data-requires-video="{{ $lesson->video_path === null ? 'true' : 'false' }}" @if($selectedMediaType !== 'video_upload') hidden @endif><label for="video_file">Replacement video file</label><input class="form-control" id="video_file" name="video_file" type="file" accept="video/mp4,video/webm" @disabled($selectedMediaType !== 'video_upload')>@if($lesson->media_type === 'video_upload')<span class="text-muted">The current video will be retained unless you upload a replacement.</span>@endif</div>
<div class="form-field full" data-media-field="youtube" @if($selectedMediaType !== 'youtube') hidden @endif><label for="youtube_url">YouTube URL</label><input class="form-control" id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url',$lesson->media_type==='youtube'?$lesson->youtube_url:'') }}" placeholder="https://www.youtube.com/watch?v=..." @required($selectedMediaType === 'youtube') @disabled($selectedMediaType !== 'youtube')>@if($lesson->media_type === 'youtube')<span class="text-muted">The current URL will be retained unless you change it.</span>@endif</div>
<div class="form-field"><label for="duration_seconds">Duration seconds</label><input class="form-control" id="duration_seconds" name="duration_seconds" type="number" min="0" value="{{ old('duration_seconds',$lesson->duration_seconds) }}"></div>
</div>
<div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Save Lesson</button><a class="button" href="{{ route('admin.tot.lessons.show',['lesson'=>$lesson,'collection'=>$collection]) }}">Cancel</a></div>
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
