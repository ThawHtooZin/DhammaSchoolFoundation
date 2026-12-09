@extends('admin.layouts.app')

@section('title', 'Admin Sign In')

@push('styles')
    <style>
        .login-shell { padding: 12px 24px 24px; }
        .login-card { width: min(526px, 100%); padding: 48px; border-radius: 5px; }
        .login-brand { display: grid; justify-items: center; margin-bottom: 26px; text-align: center; }
        .login-brand-logo { width: 92px; height: 96px; margin-bottom: 12px; object-fit: contain; }
        .login-title { margin: 0; color: #184d36; font-size: 26px; font-weight: 700; line-height: 1.3; }
        .login-subtitle { margin: 2px 0 8px; color: #184d36; font-size: 18px; font-weight: 650; }
        .login-description { margin: 0; color: #64746b; font-size: 14px; }
        .login-form .form-field { gap: 7px; margin-bottom: 16px; }
        .login-form .form-field label { color: #26372e; font-size: 14px; font-weight: 400; }
        .login-form .form-control { min-height: 38px; border-radius: 4px; }
        .login-remember { display: flex; align-items: center; gap: 8px; margin: 0 0 24px; color: #26372e; font-size: 14px; }
        .login-remember input { width: 16px; height: 16px; margin: 0; accent-color: #198754; }
        .login-submit { width: 100%; min-height: 38px; border-color: #198754; border-radius: 4px; background: #198754; }
        .login-submit:hover { border-color: #157347; background: #157347; }
        @media (max-width: 560px) {
            .login-shell { padding: 16px; }
            .login-card { padding: 32px 24px; }
            .login-title { font-size: 22px; }
        }
    </style>
@endpush

@section('body')
    <main class="login-shell">
        <section class="card login-card" aria-labelledby="login-title">
            <header class="login-brand">
                <img class="login-brand-logo" src="{{ asset('images/dhammaschoollogo.png') }}" alt="Dhamma School Foundation logo">
                <h1 class="login-title" id="login-title">Dhamma School Foundation</h1>
                <p class="login-subtitle">Administration Portal</p>
                <p class="login-description">Manage DSF Digital Resources</p>
            </header>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="login-form" method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="form-field">
                    <label for="email">Username</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>
                <div class="form-field">
                    <label for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label class="login-remember">
                    <input name="remember" type="checkbox" value="1">
                    Remember me
                </label>
                <button class="button button-primary login-submit" type="submit">Sign In</button>
            </form>
        </section>
    </main>
@endsection
