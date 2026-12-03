@extends('admin.layouts.app')

@section('title', 'Create Role')
@section('page-title', 'Create Role')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Create a role</h1>
            <p>Create a permission group, then assign permissions and admin accounts.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.roles.store') }}">
                @csrf
                <div class="form-field">
                    <label for="name">Role name</label>
                    <input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                @include('admin.roles.partials.permission-manager', [
                    'permissionGroups' => $permissionGroups,
                    'selectedPermissionIds' => old('permissions', []),
                ])
                <div class="actions" style="margin-top: 20px;">
                    <button class="button button-primary" type="submit">Create role</button>
                    <a class="button" href="{{ route('admin.roles.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
