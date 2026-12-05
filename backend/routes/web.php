<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ManagementAccountController;
use App\Http\Controllers\Admin\ManagementAuthController;
use App\Http\Controllers\Admin\NormalUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\PaymentSlipController;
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
            ->middleware('permission:users.view|management-accounts.view|roles.view|items.view|orders.view|payment-methods.view|announcements.view|activities.view')
            ->name('dashboard');

        Route::get('/activities', [ActivityController::class, 'index'])
            ->middleware('permission:activities.view')
            ->name('activities.index');
        Route::get('/activities/create', [ActivityController::class, 'create'])
            ->middleware('permission:activities.create')
            ->name('activities.create');
        Route::post('/activities', [ActivityController::class, 'store'])
            ->middleware('permission:activities.create')
            ->name('activities.store');
        Route::post('/activities/{activity}/activation', [ActivityController::class, 'updateStatus'])
            ->whereNumber('activity')
            ->middleware('permission:activities.activate')
            ->name('activities.activation');
        Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])
            ->whereNumber('activity')
            ->middleware('permission:activities.update')
            ->name('activities.edit');
        Route::patch('/activities/{activity}', [ActivityController::class, 'update'])
            ->whereNumber('activity')
            ->middleware('permission:activities.update')
            ->name('activities.update');
        Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])
            ->whereNumber('activity')
            ->middleware('permission:activities.delete')
            ->name('activities.destroy');
        Route::get('/activities/{activity}', [ActivityController::class, 'show'])
            ->whereNumber('activity')
            ->middleware('permission:activities.view')
            ->name('activities.show');

        Route::get('/announcements', [AnnouncementController::class, 'index'])
            ->middleware('permission:announcements.view')
            ->name('announcements.index');
        Route::get('/announcements/create', [AnnouncementController::class, 'create'])
            ->middleware('permission:announcements.create')
            ->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])
            ->middleware('permission:announcements.create')
            ->name('announcements.store');
        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->whereNumber('announcement')
            ->middleware('permission:announcements.update')
            ->name('announcements.edit');
        Route::patch('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->whereNumber('announcement')
            ->middleware('permission:announcements.update')
            ->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
            ->whereNumber('announcement')
            ->middleware('permission:announcements.delete')
            ->name('announcements.destroy');
        Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
            ->whereNumber('announcement')
            ->middleware('permission:announcements.view')
            ->name('announcements.show');

        Route::get('/orders', [OrderController::class, 'index'])
            ->middleware('permission:orders.view')
            ->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->whereNumber('order')
            ->middleware('permission:orders.view')
            ->name('orders.show');
        Route::post('/orders/{order}/payments/{payment}/approve', [PaymentReviewController::class, 'approve'])
            ->whereNumber(['order', 'payment'])
            ->middleware('permission:orders.approve-payment')
            ->name('orders.payments.approve');
        Route::post('/orders/{order}/payments/{payment}/reject', [PaymentReviewController::class, 'reject'])
            ->whereNumber(['order', 'payment'])
            ->middleware('permission:orders.reject-payment')
            ->name('orders.payments.reject');
        Route::get('/orders/{order}/payments/{payment}/slip', [PaymentSlipController::class, 'show'])
            ->whereNumber(['order', 'payment'])
            ->middleware('permission:orders.view')
            ->name('orders.payments.slip');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->whereNumber('order')
            ->middleware('permission:orders.update-status')
            ->name('orders.status');

        Route::get('/items', [ItemController::class, 'index'])
            ->middleware('permission:items.view')
            ->name('items.index');
        Route::get('/items/create', [ItemController::class, 'create'])
            ->middleware('permission:items.create')
            ->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])
            ->middleware('permission:items.create')
            ->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
            ->whereNumber('item')
            ->middleware('permission:items.update')
            ->name('items.edit');
        Route::patch('/items/{item}', [ItemController::class, 'update'])
            ->whereNumber('item')
            ->middleware('permission:items.update')
            ->name('items.update');
        Route::post('/items/{item}/activation', [ItemController::class, 'updateStatus'])
            ->whereNumber('item')
            ->middleware('permission:items.activate')
            ->name('items.activation');
        Route::get('/items/{item}', [ItemController::class, 'show'])
            ->whereNumber('item')
            ->middleware('permission:items.view')
            ->name('items.show');

        Route::get('/payment-methods', [PaymentMethodController::class, 'index'])
            ->middleware('permission:payment-methods.view')
            ->name('payment-methods.index');
        Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])
            ->middleware('permission:payment-methods.create')
            ->name('payment-methods.create');
        Route::post('/payment-methods', [PaymentMethodController::class, 'store'])
            ->middleware('permission:payment-methods.create')
            ->name('payment-methods.store');
        Route::get('/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.update')
            ->name('payment-methods.edit');
        Route::patch('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.update')
            ->name('payment-methods.update');
        Route::post('/payment-methods/{paymentMethod}/activation', [PaymentMethodController::class, 'updateStatus'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.activate')
            ->name('payment-methods.activation');
        Route::get('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'show'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.view')
            ->name('payment-methods.show');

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
