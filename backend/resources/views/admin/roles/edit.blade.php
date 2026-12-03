@extends('admin.layouts.app')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit {{ $role->name }}</h1>
            <p>Manage the role name and permissions available to admin accounts.</p>
        </div>
    </div>

    @can('roles.update')
        <section class="card" style="margin-bottom: 20px;">
            <div class="card-header"><h2>Role details</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf
                    @method('PATCH')
                    <div class="form-field">
                        <label for="name">Role name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" maxlength="255" required>
                    </div>
                    <div class="actions" style="margin-top: 18px;">
                        <button class="button button-primary" type="submit">Save role</button>
                        <a class="button" href="{{ route('admin.roles.index') }}">Back to roles</a>
                    </div>
                </form>
            </div>
        </section>
    @endcan

    @can('roles.assign-permissions')
        <section class="card">
            <div class="card-header"><h2>Assign permissions</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.roles.permissions.update', $role) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.roles.partials.permission-manager', [
                        'permissionGroups' => $permissionGroups,
                        'selectedPermissionIds' => old(
                            'permissions',
                            $role->permissions->pluck('id')->all()
                        ),
                    ])
                    <div class="actions">
                        <button class="button button-primary" type="submit">Save permissions</button>
                    </div>
                </form>
            </div>
        </section>
    @endcan
@endsection
