<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Dhamma School Foundation</title>
    @hasSection('body')
    <style>
        :root {
            color-scheme: light;
            --dsf-green: #126B36;
            --dsf-green-dark: #0e542a;
            --light-green: #05c150;
            --ink: #1f2937;
            --muted: #6b7280;
            --line: #e5e7eb;
            --surface: #ffffff;
            --page: #f3f5f4;
            --shadow: 0 2px 8px rgb(16 24 40 / 5%), 0 1px 2px rgb(16 24 40 / 4%);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font: 14px/1.5 Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .admin-shell { min-height: 100vh; display: grid; grid-template-columns: 252px minmax(0, 1fr); }
        .admin-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            min-height: 100vh;
            overflow-y: auto;
            padding: 24px 16px;
            background: var(--surface);
            border-right: 1px solid var(--line);
        }
        .admin-brand { display: flex; align-items: center; gap: 12px; padding: 4px 10px 28px; }
        .admin-brand-mark {
            display: grid; width: 40px; height: 40px; place-items: center; border-radius: 12px;
            background: var(--dsf-green); color: #fff; font-weight: 800; letter-spacing: -.04em;
        }
        .admin-brand-logo { width: 40px; height: 40px; flex: 0 0 40px; object-fit: contain; }
        .admin-sidebar .admin-brand-name { font-size: 19px; line-height: 1.35; }
        .admin-brand-name { color: #111827; font-size: 20px; font-weight: 700; }
        .admin-brand-caption { color: var(--muted); font-size: 11px; }
        .admin-nav-label { margin: 10px 10px 8px; color: #9ca3af; font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .admin-nav { display: grid; gap: 5px; }
        .admin-nav a {
            display: flex; align-items: center; gap: 11px; min-height: 42px; padding: 9px 11px;
            border-radius: 8px; color: #4b5563; font-weight: 500;
        }
        .admin-nav a:hover { background: var(--light-green); color: #fff; }
        .admin-nav a.active { background: var(--light-green); color: #fff; font-weight: 650; }
        .admin-nav a:focus-visible { outline: 2px solid var(--dsf-green); outline-offset: 2px; }
        .admin-nav-icon { display: inline-flex; width: 18px; height: 18px; flex: 0 0 18px; align-items: center; justify-content: center; }
        .admin-nav-icon svg { display: block; width: 18px; height: 18px; }
        .admin-main { min-width: 0; }
        .admin-topbar {
            min-height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 14px 30px; background: var(--surface); border-bottom: 1px solid var(--line);
        }
        .admin-topbar-title { margin: 0; font-size: 17px; font-weight: 650; }
        .admin-account { display: flex; align-items: center; gap: 12px; }
        .admin-account-name { color: #4b5563; font-size: 13px; }
        .admin-content { width: min(1440px, 100%); margin: 0 auto; padding: 30px; }
        .page-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
        .page-heading h1 { margin: 0; color: #111827; font-size: 24px; letter-spacing: -.025em; }
        .page-heading p { margin: 5px 0 0; color: var(--muted); }
        .card { overflow: hidden; background: var(--surface); border: 1px solid #e8ebea; border-radius: 10px; box-shadow: var(--shadow); }
        .card-body { padding: 22px; }
        .card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef0ef; }
        .card-header h2 { margin: 0; font-size: 15px; font-weight: 650; }
        .table-wrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 12px 18px; color: #6b7280; background: #f9faf9; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        td { padding: 14px 18px; border-top: 1px solid #eef0ef; vertical-align: middle; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .form-field { display: grid; gap: 6px; }
        .form-field.full { grid-column: 1 / -1; }
        .form-field label { color: #374151; font-size: 12px; font-weight: 650; }
        .content-media-list { display: grid; gap: 10px; margin: 12px 0 0; padding: 0; list-style: none; }
        .content-media-row {
            display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 12px;
            border: 1px solid var(--line); border-radius: 8px; background: #f9faf9;
        }
        .content-media-row label { display: inline-flex; align-items: center; gap: 6px; }
        .content-media-row input[type="number"] { width: 76px; min-height: 34px; padding: 5px 8px; border: 1px solid #d1d5db; border-radius: 6px; }
        .content-media-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px; margin-top: 24px;
        }
        .content-media-grid > div { min-width: 0; }
        .form-control {
            width: 100%; min-height: 40px; padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 7px;
            background: #fff; color: var(--ink); outline: none;
        }
        .form-control:focus { border-color: var(--dsf-green); box-shadow: 0 0 0 3px rgb(18 107 54 / 12%); }
        textarea.form-control { min-height: 90px; resize: vertical; }
        .filter-row { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; padding: 18px 22px; }
        .filter-row .form-field { min-width: 170px; }
        .button {
            display: inline-flex; min-height: 38px; align-items: center; justify-content: center; gap: 7px;
            padding: 8px 13px; border: 1px solid #d1d5db; border-radius: 7px; background: #fff;
            color: #374151; cursor: pointer; font-weight: 600; white-space: nowrap;
        }
        .button:hover { background: #f9fafb; }
        .button-primary { border-color: var(--dsf-green); background: var(--dsf-green); color: #fff; }
        .button-primary:hover { border-color: var(--dsf-green-dark); background: var(--dsf-green-dark); }
        .button-danger { border-color: #fecaca; color: #b91c1c; }
        .button-danger:hover { background: #fef2f2; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .text-muted { color: var(--muted); }
        .text-error { color: #b91c1c; font-size: 12px; }
        .alert { margin-bottom: 18px; padding: 12px 15px; border: 1px solid; border-radius: 8px; }
        .alert-success { border-color: #bbf7d0; background: #f0fdf4; color: #166534; }
        .alert-error { border-color: #fecaca; background: #fef2f2; color: #991b1b; }
        .badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; background: #eaf4ed; color: var(--dsf-green); font-size: 11px; font-weight: 650; }
        .pagination { padding: 16px 20px; border-top: 1px solid #eef0ef; }
        .pagination nav { display: flex; justify-content: space-between; gap: 12px; }
        .login-shell { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .login-card { width: min(440px, 100%); padding: 30px; }
        .permission-manager { display: grid; gap: 10px; margin-top: 18px; }
        .permission-toolbar {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            min-height: 44px; margin-bottom: 2px;
        }
        .permission-toolbar > div { display: flex; align-items: baseline; gap: 8px; }
        .permission-count {
            display: inline-flex; align-items: center; min-height: 24px; padding: 2px 8px;
            border-radius: 999px; background: #eaf4ed; color: var(--dsf-green); font-size: 12px; font-weight: 700;
        }
        .permission-module {
            overflow: hidden; border: 1px solid var(--line); border-radius: 9px; background: #fff;
        }
        .permission-module summary {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            min-height: 46px; padding: 10px 14px; cursor: pointer; color: #374151; font-weight: 700;
            list-style: none; background: #f9faf9;
        }
        .permission-module summary::-webkit-details-marker { display: none; }
        .permission-module summary::before { content: '›'; margin-right: 8px; color: var(--muted); font-size: 18px; transition: transform .15s ease; }
        .permission-module[open] summary::before { transform: rotate(90deg); }
        .permission-module summary > span:first-of-type { margin-right: auto; }
        .permission-module-count { color: var(--muted); font-size: 11px; font-weight: 650; }
        .permission-module-body { padding: 12px 14px 14px; }
        .permission-select-all {
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 10px;
            color: var(--dsf-green); font-size: 12px; font-weight: 700;
        }
        .permission-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .permission-option {
            display: flex; align-items: flex-start; gap: 9px; min-height: 38px;
            padding: 9px 10px; border: 1px solid #edf0ee; border-radius: 7px; background: #fff;
            color: #374151; cursor: pointer;
        }
        .permission-option:hover { border-color: #b9d2c2; background: #f7faf8; }
        .permission-option:has(input:checked) { border-color: #8eb89e; background: #eff7f2; color: #164b2b; }
        .permission-option input, .permission-select-all input { margin-top: 2px; accent-color: var(--dsf-green); }
        @media (max-width: 850px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-sidebar { position: static; height: auto; min-height: auto; overflow: visible; padding: 14px 16px; border-right: 0; border-bottom: 1px solid var(--line); }
            .admin-brand { padding: 0 8px 12px; }
            .admin-nav-label { display: none; }
            .admin-nav { display: flex; overflow-x: auto; }
            .admin-nav a { flex: 0 0 auto; }
            .admin-topbar { min-height: 60px; padding: 12px 18px; }
            .admin-content { padding: 22px 16px; }
            .permission-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-field.full { grid-column: auto; }
            .page-heading { flex-direction: column; }
            .admin-account-name { display: none; }
            .card-body { padding: 17px; }
            .permission-toolbar { align-items: flex-start; flex-direction: column; gap: 4px; }
            .permission-grid { grid-template-columns: 1fr; }
            .content-media-grid { grid-template-columns: 1fr; }
        }
    </style>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    @hasSection('body')
        @yield('body')
    @else
        <div class="admin-shell">
            <a class="sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-surface focus:px-4 focus:py-2 focus:text-ink focus:underline" href="#admin-main-content">Skip to main content</a>
            @include('layouts.admin-sidebar')
            <main class="admin-main" id="admin-main-content" tabindex="-1">
                <header class="admin-topbar">
                    <div class="admin-topbar-context" aria-label="Page location">
                        <span>Administration</span>
                        <span aria-hidden="true">/</span>
                        <p class="admin-topbar-title">@yield('page-title', 'Dashboard')</p>
                    </div>
                    <div class="admin-account">
                        <span class="admin-account-name">{{ auth('management')->user()->name }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="button" type="submit">Sign out</button>
                        </form>
                    </div>
                </header>
                <div class="admin-content">
                    @if (session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-error" role="alert">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error" role="alert">
                            <ul class="m-0 ps-[18px]">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    @endif
    @stack('scripts')
</body>
</html>
