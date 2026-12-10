<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\MagazineController;
use App\Http\Controllers\Api\MediaLibraryController;
use App\Http\Controllers\Api\MediaFileController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PaymentSlipController;
use App\Http\Controllers\Api\TotController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/items', [ItemController::class, 'index'])->name('api.items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])
    ->whereNumber('item')
    ->name('api.items.show');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('api.announcements.index');
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
    ->whereNumber('announcement')
    ->name('api.announcements.show');

Route::get('/activities', [ActivityController::class, 'index'])->name('api.activities.index');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->whereNumber('activity')
    ->name('api.activities.show');

Route::get('/media/albums', [GalleryController::class, 'index'])->name('api.media.albums.index');
Route::get('/media/albums/{album}', [GalleryController::class, 'show'])->whereNumber('album')->name('api.media.albums.show');
Route::get('/media/magazines', [MagazineController::class, 'index'])->name('api.media.magazines.index');
Route::get('/media/song-grades', [MediaLibraryController::class, 'songGrades'])->name('api.media.song-grades.index');
Route::get('/media/song-grades/{grade}/songs', [MediaLibraryController::class, 'gradeSongs'])->whereNumber('grade')->name('api.media.song-grades.songs');
Route::get('/media/dhamma-songs', [MediaLibraryController::class, 'dhammaSongs'])->name('api.media.dhamma-songs.index');

Route::get('/media-files/{mediaType}/{mediaId}/{variant?}', MediaFileController::class)
    ->whereIn('mediaType', ['photo', 'magazine', 'cover', 'song'])
    ->whereNumber('mediaId')
    ->name('api.media-files.show');

Route::get('/tot/sections', [TotController::class, 'sections'])->name('api.tot.sections');
Route::get('/tot/grades', [TotController::class, 'grades'])->name('api.tot.grades.index');
Route::get('/tot/grades/{grade}', [TotController::class, 'grade'])
    ->whereNumber('grade')
    ->name('api.tot.grades.show');
Route::get('/tot/grades/{grade}/lessons', [TotController::class, 'gradeLessons'])
    ->whereNumber('grade')
    ->name('api.tot.grades.lessons');
Route::get('/tot/lessons/{lesson}', [TotController::class, 'lesson'])
    ->whereNumber('lesson')
    ->name('api.tot.lessons.show');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'currentUser']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/cart', [CartController::class, 'show'])->name('api.cart.show');
    Route::post('/cart/items', [CartController::class, 'add'])->name('api.cart.items.add');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])
        ->whereNumber('item')
        ->name('api.cart.items.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])
        ->whereNumber('item')
        ->name('api.cart.items.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('api.cart.clear');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('api.checkout.store');

    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('api.payment-methods.index');
    Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('api.orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->whereNumber('order')->name('api.orders.cancel');
    Route::post('/orders/{order}/payment', [OrderController::class, 'submitPayment'])->whereNumber('order')->name('api.orders.payment');
    Route::get('/orders/{order}/payments/{payment}/slip', [PaymentSlipController::class, 'show'])
        ->whereNumber(['order', 'payment'])
        ->name('api.orders.payments.slip');
});
