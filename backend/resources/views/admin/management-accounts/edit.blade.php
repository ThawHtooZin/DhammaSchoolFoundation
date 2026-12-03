@extends('admin.layouts.app')

@section('title', 'Admin Management')
@section('page-title', 'Admin Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit {{ $account->name }}</h1>
            <p>Update admin account details. Leave password blank to keep it unchanged.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.management-accounts.update', $account) }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div class="form-field">
                        <label for="name">Name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $account->name) }}" required>
                        @error('name') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $account->email) }}" required>
                        @error('email') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="password">New password</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password">
                    </div>
                    <div class="form-field">
                        <label for="password_confirmation">Confirm new password</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                    </div>
                </div>
                <div class="actions" style="margin-top: 22px;">
                    <button class="button button-primary" type="submit">Save changes</button>
                    <a class="button" href="{{ route('admin.management-accounts.show', $account) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
