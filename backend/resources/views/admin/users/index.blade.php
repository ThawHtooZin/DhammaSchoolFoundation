@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>User Management</h1>
            <p>Search and review accounts registered through the public application.</p>
        </div>
    </div>

    <section class="card">
        <form class="filter-row" method="GET" action="{{ route('admin.users.index') }}">
            <div class="form-field min-w-[240px] grow">
                <label for="search">Search name or email</label>
                <input class="form-control" id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="form-field">
                <label for="registered_from">Registered from</label>
                <input class="form-control" id="registered_from" name="registered_from" type="date" value="{{ $filters['registered_from'] ?? '' }}">
            </div>
            <div class="form-field">
                <label for="registered_to">Registered to</label>
                <input class="form-control" id="registered_to" name="registered_to" type="date" value="{{ $filters['registered_to'] ?? '' }}">
            </div>
            <button class="button button-primary" type="submit">Apply filters</button>
            <a class="button" href="{{ route('admin.users.index') }}">Clear</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    @can('users.view')
                                        <a class="button" href="{{ route('admin.users.show', $user) }}">View</a>
                                    @endcan
                                    @can('users.update')
                                        <a class="button" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                    @endcan
                                    @can('users.delete')
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Permanently delete this user account and its cart? Order and donation history will be kept.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-muted" colspan="4">No matching accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $users->links() }}</div>
    </section>
@endsection
