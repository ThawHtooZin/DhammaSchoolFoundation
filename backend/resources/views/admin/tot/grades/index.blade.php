@extends('admin.layouts.app')
@section('title', $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos')
@section('page-title', $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos')
@section('content')
<div class="page-heading">
    <div><h1>{{ $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos' }}</h1><p>Manage courses across Primary, Middle, and High.</p></div>
    @can('tot-grades.create')<a class="button button-primary" href="{{ route('admin.tot.grades.create', ['collection'=>$collection]) }}">Create Course</a>@endcan
</div>
<section class="card">
    <form class="filter-row" method="GET">
        <input type="hidden" name="collection" value="{{ $collection }}"><div class="form-field"><label for="grade-search">Search courses</label><input class="form-control" id="grade-search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="255"></div>
        <div class="form-field"><label for="grade-section">Section</label><select class="form-control" id="grade-section" name="section"><option value="">All sections</option>@foreach([['value'=>'primary','label'=>'Primary'],['value'=>'middle','label'=>'Middle'],['value'=>'high','label'=>'High']] as $section)<option value="{{ $section['value'] }}" @selected(($filters['section'] ?? '') === $section['value'])>{{ $section['label'] }}</option>@endforeach</select></div>
        <button class="button" type="submit">Filter</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Section</th><th>Grade</th><th>Lessons</th><th>Status</th><th>Order</th><th></th></tr></thead><tbody>
        @forelse($grades as $grade)
            <tr><td>{{ ucfirst($grade->section) }}</td><td>@if($grade->thumbnail_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($grade->thumbnail_path) }}" alt="" class="w-20 align-middle">@endif <a href="{{ route('admin.tot.grades.show',['grade'=>$grade,'collection'=>$collection]) }}"><strong>{{ $grade->title }}</strong></a>@if($grade->description)<br><span class="text-muted">{{ $grade->description }}</span>@endif</td><td>{{ $grade->lessons_count }}</td><td><span class="badge">{{ $grade->is_published ? 'Published' : 'Draft' }}</span></td><td>{{ $grade->sort_order }}</td><td class="actions"><a class="button" href="{{ route('admin.tot.grades.show',['grade'=>$grade,'collection'=>$collection]) }}">View</a>@can('tot-grades.update')<a class="button" href="{{ route('admin.tot.grades.edit',['grade'=>$grade,'collection'=>$collection]) }}">Edit</a>@endcan</td></tr>
        @empty
            <tr><td colspan="6" class="text-muted">No ToT grades found.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="pagination">{{ $grades->links() }}</div>
</section>
@endsection
