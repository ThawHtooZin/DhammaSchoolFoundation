@extends('admin.layouts.app')
@section('title', $member->exists ? 'Edit member' : 'Add member')
@section('page-title', 'Organization Chart')
@section('content')
    <div class="page-heading"><div><h1>{{ $member->exists ? 'Edit member' : 'Add member' }}</h1></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $member->exists ? route('admin.organization-chart.members.update', $member) : route('admin.organization-chart.members.store') }}">
            @csrf
            @if($member->exists) @method('PATCH') @endif
            <div class="directory-form">
                <div class="form-field">
                    <label for="name">Name</label>
                    <input class="form-control" id="name" name="name" maxlength="255" required value="{{ old('name', $member->name) }}">
                </div>
                <div class="form-field">
                    <label for="group_id">Group</label>
                    <select class="form-control" id="group_id" name="group_id" required>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" @selected((string) old('group_id', $member->group_id) === (string) $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </select>
                </div>
                @include('admin.layouts.directory-photo', ['record' => $member])
            </div>
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save member</button>
                <a class="button" href="{{ route('admin.organization-chart.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
