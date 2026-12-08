@extends('admin.layouts.app')
@section('title', ucfirst($collection).' Video Lessons')
@section('page-title', ucfirst($collection).' Video Lessons')
@section('content')
<div class="page-heading">
    <div><h1>{{ ucfirst($collection) }} Video Lessons</h1><p>Manage lesson content and media.</p></div>
    @can('tot-lessons.create')<a class="button button-primary" href="{{ route('admin.tot.lessons.create',['collection'=>$collection]) }}">Create Lesson</a>@endcan
</div>
<section class="card">
    <form class="filter-row" method="GET">
        <input type="hidden" name="collection" value="{{ $collection }}"><div class="form-field"><label for="lesson-search">Search lessons</label><input class="form-control" id="lesson-search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="255"></div>
        <div class="form-field"><label for="lesson-grade">Grade</label><select class="form-control" id="lesson-grade" name="tot_grade_id"><option value="">All grades</option>@foreach($grades as $grade)<option value="{{ $grade->id }}" @selected(($filters['tot_grade_id'] ?? '')==$grade->id)>{{ $grade->title }}</option>@endforeach</select></div>
        <button class="button" type="submit">Filter</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Lesson</th><th>Grade</th><th>Media</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($lessons as $lesson)
            <tr><td><a href="{{ route('admin.tot.lessons.show',['lesson'=>$lesson,'collection'=>$collection]) }}"><strong>{{ $lesson->title }}</strong></a><br><span class="text-muted">Lesson {{ $lesson->lesson_number }}</span></td><td>{{ $lesson->grade->title }}</td><td>{{ $lesson->media_type === 'youtube' ? 'YouTube' : 'Uploaded video' }}</td><td><span class="badge">{{ $lesson->is_published ? 'Published' : 'Draft' }}</span></td><td class="actions"><a class="button" href="{{ route('admin.tot.lessons.show',['lesson'=>$lesson,'collection'=>$collection]) }}">View</a>@can('tot-lessons.update')<a class="button" href="{{ route('admin.tot.lessons.edit',['lesson'=>$lesson,'collection'=>$collection]) }}">Edit</a>@endcan</td></tr>
        @empty
            <tr><td colspan="5" class="text-muted">No lessons found.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="pagination">{{ $lessons->links() }}</div>
</section>
@endsection
