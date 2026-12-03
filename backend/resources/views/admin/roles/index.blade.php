@extends('admin.layouts.app')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Roles</h1>
            <p>Roles are custom permission groups assigned only to admin accounts.</p>
        </div>
        @can('roles.create')
            <a class="button button-primary" href="{{ route('admin.roles.create') }}">Add role</a>
        @endcan
    </div>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Admin accounts</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td>{{ $role->management_accounts_count }}</td>
                            <td>
                                <div class="actions">
                                    @forelse ($role->permissions as $permission)
                                        <span class="badge">{{ \App\Support\PermissionCatalog::all()[$permission->name]['label'] ?? 'Predefined capability' }}</span>
                                    @empty
                                        <span class="text-muted">No permissions</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                    @canany(['roles.update', 'roles.assign-permissions'])
                                        <a class="button" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
                                    @endcanany
                                    @can('roles.delete')
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role? Admin accounts must be reassigned first.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-muted" colspan="4">No management roles have been created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-muted" style="margin: 0; padding: 14px 18px; border-top: 1px solid #eef0ef;">
            Reassign admin accounts from a role before deleting it.
        </p>
        <div class="pagination">{{ $roles->links() }}</div>
    </section>
@endsection
