@extends('admin.layouts.app')
@section('title','Create Training Course')
@section('page-title', $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos')
@section('content')
<div class="page-heading"><div><h1>Create Course</h1><p>{{ ucfirst($collection) }} collection · Primary, Middle, or High.</p></div></div>
<section class="card card-body">
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.tot.grades.store',['collection'=>$collection]) }}">
@csrf
<div class="form-grid">
<div class="form-field"><label for="section">Section</label><select class="form-control" id="section" name="section" required>@foreach($sections as $section)<option value="{{ $section['value'] }}" @selected(old('section')==$section['value'])>{{ $section['label'] }}</option>@endforeach</select></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description') }}</textarea></div>
<div class="form-field full"><label for="thumbnail_file">Course thumbnail</label><input class="form-control" id="thumbnail_file" name="thumbnail_file" type="file" accept="image/jpeg,image/png,image/webp" required></div>
<div class="form-field"><label for="sort_order">Sort order</label><input class="form-control" id="sort_order" name="sort_order" type="number" value="{{ old('sort_order',0) }}"></div>
<div class="form-field"><label>Publication</label><label><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',1))> Published</label></div>
</div>
<div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Create Course</button><a class="button" href="{{ route('admin.tot.grades.index',['collection'=>$collection]) }}">Cancel</a></div>
</form>
</section>
@endsection
