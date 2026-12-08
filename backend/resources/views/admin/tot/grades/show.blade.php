@extends('admin.layouts.app')
@section('title', $grade->title)
@section('page-title', $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos')
@section('content')
<div class="page-heading"><div><h1>{{ $grade->title }}</h1><p>{{ ucfirst($collection) }} · {{ ucfirst($grade->section) }}</p></div>@can('tot-grades.update')<a class="button button-primary" href="{{ route('admin.tot.grades.edit',['grade'=>$grade,'collection'=>$collection]) }}">Edit Course</a>@endcan</div>
@if($grade->thumbnail_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($grade->thumbnail_path) }}" alt="Course thumbnail" width="320">@endif
<section class="card card-body"><p>{{ $grade->description ?: 'No description.' }}</p><p><strong>{{ $grade->lessons->count() }}</strong> lessons · Order {{ $grade->sort_order }}</p></section>
<section class="card" style="margin-top:18px"><div class="card-header"><h2>Lessons</h2></div><div class="card-body">@forelse($grade->lessons as $lesson)<div><strong>{{ $lesson->lesson_number }}. {{ $lesson->title }}</strong> — {{ $lesson->media_type === 'youtube' ? 'YouTube' : 'Uploaded video' }}</div>@empty<span class="text-muted">No lessons attached.</span>@endforelse</div></section>
<div class="actions" style="margin-top:18px">@can('tot-grades.publish')<form method="POST" action="{{ route('admin.tot.grades.publication',['grade'=>$grade,'collection'=>$collection]) }}">@csrf<input type="hidden" name="is_published" value="{{ $grade->is_published ? '0' : '1' }}"><button class="button">{{ $grade->is_published ? 'Unpublish' : 'Publish' }}</button></form>@endcan
@can('tot-grades.reorder')<form method="POST" action="{{ route('admin.tot.grades.reorder',['grade'=>$grade,'collection'=>$collection]) }}" class="actions">@csrf<label for="grade-sort-order">Display order</label><input class="form-control" id="grade-sort-order" name="sort_order" type="number" min="0" value="{{ $grade->sort_order }}" required><button class="button" type="submit">Update order</button></form>@endcan
@can('tot-grades.delete')
    @if(!$grade->lessons->count())
        <form method="POST" action="{{ route('admin.tot.grades.destroy',['grade'=>$grade,'collection'=>$collection]) }}" onsubmit="return confirm('Delete this course?')">
            @csrf
            @method('DELETE')
            <button class="button button-danger" type="submit">Delete</button>
        </form>
    @endif
@endcan
</div>
@endsection
