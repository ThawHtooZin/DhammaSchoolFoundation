@extends('admin.layouts.app')
@section('title',$lesson->title)
@section('page-title', ucfirst($collection).' Video Lessons')
@section('content')
<div class="page-heading"><div><h1>{{ $lesson->title }}</h1><p>{{ $lesson->grade->title }} · Lesson {{ $lesson->lesson_number }}</p></div>@can('tot-lessons.update')<a class="button button-primary" href="{{ route('admin.tot.lessons.edit',['lesson'=>$lesson,'collection'=>$collection]) }}">Edit Lesson</a>@endcan</div>
<section class="card card-body"><p>{{ $lesson->description ?: 'No description.' }}</p><p><strong>Media:</strong> {{ $lesson->media_type === 'youtube' ? 'YouTube' : 'Uploaded video' }}</p></section>
<div class="actions" style="margin-top:18px">@can('tot-lessons.publish')<form method="POST" action="{{ route('admin.tot.lessons.publication',['lesson'=>$lesson,'collection'=>$collection]) }}">@csrf<input type="hidden" name="is_published" value="{{ $lesson->is_published ? '0':'1' }}"><button class="button">{{ $lesson->is_published?'Unpublish':'Publish' }}</button></form>@endcan
@can('tot-lessons.reorder')<form method="POST" action="{{ route('admin.tot.lessons.reorder',['lesson'=>$lesson,'collection'=>$collection]) }}" class="actions">@csrf<label for="lesson-sort-order">Display order</label><input class="form-control" id="lesson-sort-order" name="sort_order" type="number" min="0" value="{{ $lesson->sort_order }}" required><button class="button" type="submit">Update order</button></form>@endcan
@can('tot-lessons.delete')<form method="POST" action="{{ route('admin.tot.lessons.destroy',['lesson'=>$lesson,'collection'=>$collection]) }}" onsubmit="return confirm('Delete this lesson?')">@csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button></form>@endcan</div>
@endsection
