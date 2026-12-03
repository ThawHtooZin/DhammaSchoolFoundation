@extends('admin.layouts.app')

@section('title', 'Admin Management')
@section('page-title', 'Admin Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $account->name }}</h1>
            <p>{{ $account->email }}</p>
        </div>
        @can('management-accounts.update')
            <a class="button button-primary" href="{{ route('admin.management-accounts.edit', $account) }}">Edit account</a>
        @endcan
    </div>

    <section class="card" style="margin-bottom: 20px;">
        <div class="card-header"><h2>Assigned roles</h2></div>
        <div class="card-body">
            @forelse ($account->roles as $role)
                <div style="margin-bottom: 12px;">
                    <strong>{{ $role->name }}</strong>
                    <div class="actions" style="margin-top: 7px;">
                        @foreach ($role->permissions as $permission)
                            <span class="badge">{{ \App\Support\PermissionCatalog::all()[$permission->name]['label'] ?? 'Predefined capability' }}</span>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-muted">No roles assigned.</p>
            @endforelse
        </div>
    </section>

    @can('management-accounts.assign-roles')
        <section class="card">
            <div class="card-header"><h2>Assign roles</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.management-accounts.roles.update', $account) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        @foreach ($roles as $role)
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input name="roles[]" type="checkbox" value="{{ $role->id }}" @checked($account->roles->contains('id', $role->id))>
                                {{ $role->name }}
                            </label>
                        @endforeach
                    </div>
                    <div class="actions" style="margin-top: 20px;">
                        <button class="button button-primary" type="submit">Save role assignments</button>
                    </div>
                </form>
            </div>
        </section>
    @endcan
@endsection
