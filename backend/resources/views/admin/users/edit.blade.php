@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit user details</h1>
            <p>Only the allowed public account details can be changed here.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-header"><h2>{{ $user->name }}</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div class="form-field">
                        <label for="name">Name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <span class="text-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="actions" style="margin-top: 22px;">
                    <button class="button button-primary" type="submit">Save changes</button>
                    <a class="button" href="{{ route('admin.users.show', $user) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
