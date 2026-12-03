@extends('admin.layouts.app')

@section('title', 'Admin Sign In')

@section('body')
    <main class="login-shell">
        <section class="card login-card">
            <div class="admin-brand" style="padding: 0 0 22px;">
                <span class="admin-brand-mark">DSF</span>
                <span>
                    <span class="admin-brand-name" style="display: block;">Dhamma School</span>
                    <span class="admin-brand-caption">Management Sign In</span>
                </span>
            </div>
            <h1 style="margin: 0 0 6px; font-size: 23px;">Welcome back</h1>
            <p class="text-muted" style="margin: 0 0 22px;">Sign in to Admin Management with your administrator credentials.</p>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="form-field" style="margin-bottom: 16px;">
                    <label for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                    <label for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label style="display: flex; align-items: center; gap: 8px; margin: 0 0 20px; color: #4b5563;">
                    <input name="remember" type="checkbox" value="1">
                    Remember me
                </label>
                <button class="button button-primary" style="width: 100%;" type="submit">Sign in</button>
            </form>
        </section>
    </main>
@endsection
