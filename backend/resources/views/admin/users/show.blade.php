@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $user->name }}</h1>
            <p>Public user account details</p>
        </div>
        @can('users.update')
            <a class="button button-primary" href="{{ route('admin.users.edit', $user) }}">Edit user</a>
        @endcan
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
