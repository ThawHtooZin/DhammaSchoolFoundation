@extends('admin.layouts.app')
@section('title', $profile->exists ? 'Edit ToT teacher' : 'Add ToT teacher')
@section('page-title', 'ToT Teachers')
@section('content')
    <div class="page-heading"><div><h1>{{ $profile->exists ? 'Edit ToT teacher' : 'Add ToT teacher' }}</h1></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $profile->exists ? route('admin.tot.profiles.update', $profile) : route('admin.tot.profiles.store') }}">
            @csrf
            @if($profile->exists) @method('PATCH') @endif
            <div class="directory-form">
                <div class="form-field">
                    <label for="name">Name</label>
                    <input class="form-control" id="name" name="name" maxlength="255" required value="{{ old('name', $profile->name) }}">
                </div>
                <div class="form-field">
                    <label for="position">Position</label>
                    <input class="form-control" id="position" name="position" maxlength="255" required value="{{ old('position', $profile->position) }}">
                </div>
                <div class="form-field">
                    <label for="type">Section</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="technician" @selected(old('type', $profile->type) === 'technician')>Technician</option>
                        <option value="instructor" @selected(old('type', $profile->type) === 'instructor')>Instructor</option>
                    </select>
                </div>
                @include('admin.layouts.directory-photo', ['record' => $profile])
            </div>
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save teacher</button>
                <a class="button" href="{{ route('admin.tot.profiles.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
