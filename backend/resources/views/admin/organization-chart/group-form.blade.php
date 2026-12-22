@extends('admin.layouts.app')
@section('title', $group->exists ? 'Edit group' : 'Add group')
@section('page-title', 'Organization Chart')
@section('content')
    <div class="page-heading"><div><h1>{{ $group->exists ? 'Edit group' : 'Add group' }}</h1></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ $group->exists ? route('admin.organization-chart.groups.update', $group) : route('admin.organization-chart.groups.store') }}">
            @csrf
            @if($group->exists) @method('PATCH') @endif
            <div class="form-field">
                <label for="name">Group name</label>
                <input class="form-control" id="name" name="name" maxlength="255" required value="{{ old('name', $group->name) }}">
            </div>
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save group</button>
                <a class="button" href="{{ route('admin.organization-chart.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
