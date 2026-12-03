@extends('admin.layouts.app')

@section('title', 'Admin Management')
@section('page-title', 'Admin Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Add an admin account</h1>
            <p>Create an administrator identity separate from public user accounts.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.management-accounts.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-field">
                        <label for="name">Name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required>
                        @error('email') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="password">Password (at least 12 characters)</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
                    </div>
                    <div class="form-field">
                        <label for="password_confirmation">Confirm password</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="actions" style="margin-top: 22px;">
                    <button class="button button-primary" type="submit">Create admin account</button>
                    <a class="button" href="{{ route('admin.management-accounts.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
