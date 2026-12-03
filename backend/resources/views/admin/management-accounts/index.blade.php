@extends('admin.layouts.app')

@section('title', 'Admin Management')
@section('page-title', 'Admin Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Admin Management</h1>
            <p>Manage the separate administrator accounts that can enter the dashboard.</p>
        </div>
        @can('management-accounts.create')
            <a class="button button-primary" href="{{ route('admin.management-accounts.create') }}">Add admin account</a>
        @endcan
    </div>

    <section class="card">
        <form class="filter-row" method="GET" action="{{ route('admin.management-accounts.index') }}">
            <div class="form-field" style="flex: 1 1 250px;">
                <label for="search">Search name or email</label>
                <input class="form-control" id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}">
            </div>
            <button class="button button-primary" type="submit">Search</button>
            <a class="button" href="{{ route('admin.management-accounts.index') }}">Clear</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr>
                            <td><a href="{{ route('admin.management-accounts.show', $account) }}">{{ $account->name }}</a></td>
                            <td>{{ $account->email }}</td>
                            <td>
                                @forelse ($account->roles as $role)
                                    <span class="badge">{{ $role->name }}</span>
                                @empty
                                    <span class="text-muted">No roles</span>
                                @endforelse
                            </td>
                            <td>{{ $account->created_at?->format('M j, Y') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    @can('management-accounts.view')
                                        <a class="button" href="{{ route('admin.management-accounts.show', $account) }}">View</a>
                                    @endcan
                                    @can('management-accounts.update')
                                        <a class="button" href="{{ route('admin.management-accounts.edit', $account) }}">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-muted" colspan="5">No admin accounts match this search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $accounts->links() }}</div>
    </section>
@endsection
