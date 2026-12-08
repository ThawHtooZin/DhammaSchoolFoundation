@extends('admin.layouts.app')
@section('title','Edit Training Course')
@section('page-title', $collection === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos')
@section('content')
<div class="page-heading"><div><h1>Edit {{ $grade->title }}</h1></div></div>
<section class="card card-body">
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.tot.grades.update',['grade'=>$grade,'collection'=>$collection]) }}">
@csrf @method('PATCH')
<div class="form-grid">
<div class="form-field"><label for="section">Section</label><select class="form-control" id="section" name="section" required>@foreach($sections as $section)<option value="{{ $section['value'] }}" @selected(old('section',$grade->section)===$section['value'])>{{ $section['label'] }}</option>@endforeach</select></div>
<div class="form-field full"><label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title',$grade->title) }}" required maxlength="255"></div>
<div class="form-field full"><label for="description">Description</label><textarea class="form-control" id="description" name="description" maxlength="10000">{{ old('description',$grade->description) }}</textarea></div>
<div class="form-field full">@if($grade->thumbnail_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($grade->thumbnail_path) }}" alt="Current thumbnail" class="mb-3 w-[180px] max-w-full object-contain"><br>@endif<label for="thumbnail_file">Replace course thumbnail (optional)</label><input class="form-control" id="thumbnail_file" name="thumbnail_file" type="file" accept="image/jpeg,image/png,image/webp"></div>
</div>
<div class="actions mt-5"><button class="button button-primary" type="submit">Save Course</button><a class="button" href="{{ route('admin.tot.grades.show',['grade'=>$grade,'collection'=>$collection]) }}">Cancel</a></div>
</form>
</section>
@endsection
