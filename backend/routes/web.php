<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DhammaSongController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GradeSongController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\MagazineIssueController;
use App\Http\Controllers\Admin\ManagementAccountController;
use App\Http\Controllers\Admin\ManagementAuthController;
use App\Http\Controllers\Admin\NormalUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\PaymentSlipController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\TotGradeController;
use App\Http\Controllers\Admin\TotLessonController;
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
            ->middleware('permission:users.view|management-accounts.view|roles.view|items.view|orders.view|payment-methods.view|announcements.view|activities.view|tot-grades.view|tot-lessons.view|media-gallery.view|media-magazines.view|media-classes.view|media-grade-songs.view|media-dhamma-songs.view')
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

        foreach (['student' => 'Student Teaching Videos', 'teacher' => 'Teacher Training Videos'] as $collection => $label) {
            Route::get("/tot/{$collection}-videos", [TotGradeController::class, 'index'])
                ->middleware('permission:tot-grades.view')
                ->defaults('collection', $collection)
                ->name("tot.{$collection}.index");
            Route::get("/tot/{$collection}-videos/lessons", [TotLessonController::class, 'index'])
                ->middleware('permission:tot-lessons.view')
                ->defaults('collection', $collection)
                ->name("tot.{$collection}.lessons");
        }

        Route::get('/tot/grades', [TotGradeController::class, 'index'])
            ->middleware('permission:tot-grades.view')
            ->name('tot.grades.index');
        Route::get('/tot/grades/create', [TotGradeController::class, 'create'])
            ->middleware('permission:tot-grades.create')
            ->name('tot.grades.create');
        Route::post('/tot/grades', [TotGradeController::class, 'store'])
            ->middleware('permission:tot-grades.create')
            ->name('tot.grades.store');
        Route::get('/tot/grades/{grade}', [TotGradeController::class, 'show'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.view')
            ->name('tot.grades.show');
        Route::get('/tot/grades/{grade}/edit', [TotGradeController::class, 'edit'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.update')
            ->name('tot.grades.edit');
        Route::patch('/tot/grades/{grade}', [TotGradeController::class, 'update'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.update')
            ->name('tot.grades.update');
        Route::post('/tot/grades/{grade}/publication', [TotGradeController::class, 'updateStatus'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.publish')
            ->name('tot.grades.publication');
        Route::post('/tot/grades/{grade}/reorder', [TotGradeController::class, 'reorder'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.reorder')
            ->name('tot.grades.reorder');
        Route::delete('/tot/grades/{grade}', [TotGradeController::class, 'destroy'])
            ->whereNumber('grade')
            ->middleware('permission:tot-grades.delete')
            ->name('tot.grades.destroy');

        Route::get('/tot/lessons', [TotLessonController::class, 'index'])
            ->middleware('permission:tot-lessons.view')
            ->name('tot.lessons.index');
        Route::get('/tot/lessons/create', [TotLessonController::class, 'create'])
            ->middleware('permission:tot-lessons.create')
            ->name('tot.lessons.create');
        Route::post('/tot/lessons', [TotLessonController::class, 'store'])
            ->middleware('permission:tot-lessons.create')
            ->name('tot.lessons.store');
        Route::get('/tot/lessons/{lesson}', [TotLessonController::class, 'show'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.view')
            ->name('tot.lessons.show');
        Route::get('/tot/lessons/{lesson}/edit', [TotLessonController::class, 'edit'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.update')
            ->name('tot.lessons.edit');
        Route::patch('/tot/lessons/{lesson}', [TotLessonController::class, 'update'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.update')
            ->name('tot.lessons.update');
        Route::post('/tot/lessons/{lesson}/publication', [TotLessonController::class, 'updateStatus'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.publish')
            ->name('tot.lessons.publication');
        Route::post('/tot/lessons/{lesson}/reorder', [TotLessonController::class, 'reorder'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.reorder')
            ->name('tot.lessons.reorder');
        Route::delete('/tot/lessons/{lesson}', [TotLessonController::class, 'destroy'])
            ->whereNumber('lesson')
            ->middleware('permission:tot-lessons.delete')
            ->name('tot.lessons.destroy');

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

        Route::prefix('media')->name('media.')->group(function () {
            Route::get('/gallery', [GalleryAlbumController::class, 'index'])->middleware('permission:media-gallery.view')->name('gallery.index');
            Route::get('/gallery/create', [GalleryAlbumController::class, 'create'])->middleware('permission:media-gallery.create')->name('gallery.create');
            Route::post('/gallery', [GalleryAlbumController::class, 'store'])->middleware('permission:media-gallery.create')->name('gallery.store');
            Route::get('/gallery/{galleryAlbum}/edit', [GalleryAlbumController::class, 'edit'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.update')->name('gallery.edit');
            Route::patch('/gallery/{galleryAlbum}', [GalleryAlbumController::class, 'update'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.update')->name('gallery.update');
            Route::post('/gallery/{galleryAlbum}/publication', [GalleryAlbumController::class, 'updateStatus'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.publish')->name('gallery.publication');
            Route::post('/gallery/{galleryAlbum}/reorder', [GalleryAlbumController::class, 'reorder'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.reorder')->name('gallery.reorder');
            Route::post('/gallery/{galleryAlbum}/photos/reorder', [GalleryAlbumController::class, 'reorderPhotos'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.reorder')->name('gallery.photos.reorder');
            Route::delete('/gallery/{galleryAlbum}', [GalleryAlbumController::class, 'destroy'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.delete')->name('gallery.destroy');
            Route::get('/gallery/{galleryAlbum}', [GalleryAlbumController::class, 'show'])->whereNumber('galleryAlbum')->middleware('permission:media-gallery.view')->name('gallery.show');

            Route::get('/magazines', [MagazineIssueController::class, 'index'])->middleware('permission:media-magazines.view')->name('magazines.index');
            Route::get('/magazines/create', [MagazineIssueController::class, 'create'])->middleware('permission:media-magazines.create')->name('magazines.create');
            Route::post('/magazines', [MagazineIssueController::class, 'store'])->middleware('permission:media-magazines.create')->name('magazines.store');
            Route::get('/magazines/{magazineIssue}/edit', [MagazineIssueController::class, 'edit'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.update')->name('magazines.edit');
            Route::patch('/magazines/{magazineIssue}', [MagazineIssueController::class, 'update'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.update')->name('magazines.update');
            Route::post('/magazines/{magazineIssue}/publication', [MagazineIssueController::class, 'updateStatus'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.publish')->name('magazines.publication');
            Route::post('/magazines/{magazineIssue}/reorder', [MagazineIssueController::class, 'reorder'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.reorder')->name('magazines.reorder');
            Route::delete('/magazines/{magazineIssue}', [MagazineIssueController::class, 'destroy'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.delete')->name('magazines.destroy');
            Route::get('/magazines/{magazineIssue}', [MagazineIssueController::class, 'show'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.view')->name('magazines.show');

            Route::get('/classes', [SchoolClassController::class, 'index'])->middleware('permission:media-classes.view')->name('classes.index');
            Route::get('/classes/create', [SchoolClassController::class, 'create'])->middleware('permission:media-classes.create')->name('classes.create');
            Route::post('/classes', [SchoolClassController::class, 'store'])->middleware('permission:media-classes.create')->name('classes.store');
            Route::get('/classes/{schoolClass}/edit', [SchoolClassController::class, 'edit'])->whereNumber('schoolClass')->middleware('permission:media-classes.update')->name('classes.edit');
            Route::patch('/classes/{schoolClass}', [SchoolClassController::class, 'update'])->whereNumber('schoolClass')->middleware('permission:media-classes.update')->name('classes.update');
            Route::post('/classes/{schoolClass}/activation', [SchoolClassController::class, 'updateStatus'])->whereNumber('schoolClass')->middleware('permission:media-classes.activate')->name('classes.activation');
            Route::post('/classes/{schoolClass}/reorder', [SchoolClassController::class, 'reorder'])->whereNumber('schoolClass')->middleware('permission:media-classes.reorder')->name('classes.reorder');
            Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])->whereNumber('schoolClass')->middleware('permission:media-classes.delete')->name('classes.destroy');

            Route::get('/grade-songs', [GradeSongController::class, 'index'])->middleware('permission:media-grade-songs.view')->name('grade-songs.index');
            Route::get('/grade-songs/create', [GradeSongController::class, 'create'])->middleware('permission:media-grade-songs.create')->name('grade-songs.create');
            Route::post('/grade-songs', [GradeSongController::class, 'store'])->middleware('permission:media-grade-songs.create')->name('grade-songs.store');
            Route::get('/grade-songs/{songTrack}/edit', [GradeSongController::class, 'edit'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.update')->name('grade-songs.edit');
            Route::patch('/grade-songs/{songTrack}', [GradeSongController::class, 'update'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.update')->name('grade-songs.update');
            Route::post('/grade-songs/{songTrack}/publication', [GradeSongController::class, 'updateStatus'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.publish')->name('grade-songs.publication');
            Route::post('/grade-songs/{songTrack}/reorder', [GradeSongController::class, 'reorder'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.reorder')->name('grade-songs.reorder');
            Route::delete('/grade-songs/{songTrack}', [GradeSongController::class, 'destroy'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.delete')->name('grade-songs.destroy');

            Route::get('/dhamma-songs', [DhammaSongController::class, 'index'])->middleware('permission:media-dhamma-songs.view')->name('dhamma-songs.index');
            Route::get('/dhamma-songs/create', [DhammaSongController::class, 'create'])->middleware('permission:media-dhamma-songs.create')->name('dhamma-songs.create');
            Route::post('/dhamma-songs', [DhammaSongController::class, 'store'])->middleware('permission:media-dhamma-songs.create')->name('dhamma-songs.store');
            Route::get('/dhamma-songs/{songTrack}/edit', [DhammaSongController::class, 'edit'])->whereNumber('songTrack')->middleware('permission:media-dhamma-songs.update')->name('dhamma-songs.edit');
            Route::patch('/dhamma-songs/{songTrack}', [DhammaSongController::class, 'update'])->whereNumber('songTrack')->middleware('permission:media-dhamma-songs.update')->name('dhamma-songs.update');
            Route::post('/dhamma-songs/{songTrack}/publication', [DhammaSongController::class, 'updateStatus'])->whereNumber('songTrack')->middleware('permission:media-dhamma-songs.publish')->name('dhamma-songs.publication');
            Route::post('/dhamma-songs/{songTrack}/reorder', [DhammaSongController::class, 'reorder'])->whereNumber('songTrack')->middleware('permission:media-dhamma-songs.reorder')->name('dhamma-songs.reorder');
            Route::delete('/dhamma-songs/{songTrack}', [DhammaSongController::class, 'destroy'])->whereNumber('songTrack')->middleware('permission:media-dhamma-songs.delete')->name('dhamma-songs.destroy');
        });

    });
});
