@extends('admin.layouts.app')
@section('title','Create ToT Grade')
@section('page-title','ToT Grades')
@section('content')
<div class="page-heading"><div><h1>Create ToT Grade</h1><p>Add a grade to Primary, Middle, or High.</p></div></div>
<section class="card card-body">
<form method="POST" action="{{ route('admin.tot.grades.store') }}">
@csrf
<div class="form-grid">
<div class="form-field"><label for="section">Section</label><select class="form-control" id="section" name="section" required>@foreach($sections as $section)<option value="{{ $section['value'] }}" @selected(old('section')==$section['value'])>{{ $section['label'] }}</option>@endforeach</select></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description') }}</textarea></div>
<div class="form-field"><label for="sort_order">Sort order</label><input class="form-control" id="sort_order" name="sort_order" type="number" value="{{ old('sort_order',0) }}"></div>
<div class="form-field"><label>Publication</label><label><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',1))> Published</label></div>
</div>
<div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Create Grade</button><a class="button" href="{{ route('admin.tot.grades.index') }}">Cancel</a></div>
</form>
</section>
@endsection
