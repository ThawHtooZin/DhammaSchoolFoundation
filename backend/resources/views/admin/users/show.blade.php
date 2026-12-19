@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $user->name }}</h1>
            <p>Public user account details</p>
        </div>
        <div class="actions">
            @can('users.update')
                <a class="button button-primary" href="{{ route('admin.users.edit', $user) }}">Edit user</a>
            @endcan
            @can('users.delete')
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Permanently delete this user account and its cart? Order and donation history will be kept.');">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete user</button>
                </form>
            @endcan
        </div>
    </div>

    <section class="card">
        <div class="card-header"><h2>Account information</h2></div>
        <div class="card-body">
            <dl class="form-grid">
                <div>
                    <dt class="text-muted">Name</dt>
                    <dd>{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Email</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Registered</dt>
                    <dd>{{ $user->created_at?->format('M j, Y H:i') ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </section>
@endsection
