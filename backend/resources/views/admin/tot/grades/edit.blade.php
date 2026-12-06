@extends('admin.layouts.app')
@section('title','Edit ToT Grade')
@section('page-title','ToT Grades')
@section('content')
<div class="page-heading"><div><h1>Edit {{ $grade->title }}</h1></div></div>
<section class="card card-body">
<form method="POST" action="{{ route('admin.tot.grades.update',$grade) }}">
@csrf @method('PATCH')
<div class="form-grid">
<div class="form-field"><label for="section">Section</label><select class="form-control" id="section" name="section" required>@foreach($sections as $section)<option value="{{ $section['value'] }}" @selected(old('section',$grade->section)===$section['value'])>{{ $section['label'] }}</option>@endforeach</select></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title',$grade->title) }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description',$grade->description) }}</textarea></div>
</div>
<div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Save Grade</button><a class="button" href="{{ route('admin.tot.grades.show',$grade) }}">Cancel</a></div>
</form>
</section>
@endsection
