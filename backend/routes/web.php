<?php

use App\Http\Controllers\Admin\ManagementAccountController;
use App\Http\Controllers\Admin\ManagementAuthController;
use App\Http\Controllers\Admin\NormalUserController;
use App\Http\Controllers\Admin\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [ManagementAuthController::class, 'create'])->name('login');
    Route::post('/login', [ManagementAuthController::class, 'store'])->name('login.store');

    Route::middleware('auth:management')->group(function () {
        Route::post('/logout', [ManagementAuthController::class, 'destroy'])->name('logout');

        Route::get('/', fn () => view('admin.dashboard'))
            ->middleware('permission:users.view|management-accounts.view|roles.view')
            ->name('dashboard');

        Route::get('/users', [NormalUserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');
        Route::get('/users/{user}', [NormalUserController::class, 'show'])
            ->whereNumber('user')
            ->middleware('permission:users.view')
            ->name('users.show');
        Route::get('/users/{user}/edit', [NormalUserController::class, 'edit'])
            ->whereNumber('user')
            ->middleware('permission:users.update')
            ->name('users.edit');
        Route::patch('/users/{user}', [NormalUserController::class, 'update'])
            ->whereNumber('user')
            ->middleware('permission:users.update')
            ->name('users.update');

        Route::get('/management-accounts', [ManagementAccountController::class, 'index'])
            ->middleware('permission:management-accounts.view')
            ->name('management-accounts.index');
        Route::get('/management-accounts/create', [ManagementAccountController::class, 'create'])
            ->middleware('permission:management-accounts.create')
            ->name('management-accounts.create');
        Route::post('/management-accounts', [ManagementAccountController::class, 'store'])
            ->middleware('permission:management-accounts.create')
            ->name('management-accounts.store');
        Route::get('/management-accounts/{account}', [ManagementAccountController::class, 'show'])
            ->whereNumber('account')
            ->middleware('permission:management-accounts.view')
            ->name('management-accounts.show');
        Route::get('/management-accounts/{account}/edit', [ManagementAccountController::class, 'edit'])
            ->whereNumber('account')
            ->middleware('permission:management-accounts.update')
            ->name('management-accounts.edit');
        Route::patch('/management-accounts/{account}', [ManagementAccountController::class, 'update'])
            ->whereNumber('account')
            ->middleware('permission:management-accounts.update')
            ->name('management-accounts.update');
        Route::put('/management-accounts/{account}/roles', [ManagementAccountController::class, 'updateRoles'])
            ->whereNumber('account')
            ->middleware('permission:management-accounts.assign-roles')
            ->name('management-accounts.roles.update');

        Route::get('/roles', [RoleController::class, 'index'])
            ->middleware('permission:roles.view')
            ->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])
            ->middleware('permission:roles.create')
            ->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])
            ->middleware('permission:roles.create')
            ->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
            ->whereNumber('role')
            ->middleware('permission:roles.update|roles.assign-permissions')
            ->name('roles.edit');
        Route::patch('/roles/{role}', [RoleController::class, 'update'])
            ->whereNumber('role')
            ->middleware('permission:roles.update')
            ->name('roles.update');
        Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
            ->whereNumber('role')
            ->middleware('permission:roles.assign-permissions')
            ->name('roles.permissions.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
            ->whereNumber('role')
            ->middleware('permission:roles.delete')
            ->name('roles.destroy');

    });
});
