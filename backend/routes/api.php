<?php

use App\Http\Controllers\Api\AccountDeletionController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\DonationDetailsController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\MagazinesJournalsController;
use App\Http\Controllers\Api\MediaFileController;
use App\Http\Controllers\Api\MediaLibraryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PaymentSlipController;
use App\Http\Controllers\Api\PublicDirectoryController;
use App\Http\Controllers\Api\SchoolRegisterController;
use App\Http\Controllers\Api\TotController;
use App\Http\Controllers\Api\TrafficViewController;
use Illuminate\Support\Facades\Route;

Route::post('/site-analytics/views', TrafficViewController::class)
    ->middleware('throttle:120,1')
    ->name('api.site-analytics.views');

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register/code', [AuthController::class, 'requestRegistrationCode']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/google', [AuthController::class, 'googleLogin']);
});

Route::post('/password/forgot', [PasswordResetController::class, 'requestCode'])
    ->middleware('throttle:10,1')
    ->name('api.password.forgot');
Route::post('/password/reset', [PasswordResetController::class, 'reset'])
    ->middleware('throttle:20,1')
    ->name('api.password.reset');

Route::middleware('throttle:20,1')->prefix('account-deletion')->group(function () {
    Route::post('/code', [AccountDeletionController::class, 'requestCode']);
    Route::post('/verify', [AccountDeletionController::class, 'verify']);
    Route::post('/confirm', [AccountDeletionController::class, 'confirm']);
});

Route::get('/donation-details', DonationDetailsController::class)->name('api.donations.details');
Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('api.payment-methods.index');

Route::get('/items', [ItemController::class, 'index'])->name('api.items.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');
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

Route::get('/media/magazines-journals', [MagazinesJournalsController::class, 'index'])->name('api.media.magazines-journals.index');
// Keep the old collection path available for existing clients.
Route::get('/media/magazines', [MagazinesJournalsController::class, 'index'])->name('api.media.magazines.index');
Route::get('/media/grades', [MediaLibraryController::class, 'grades'])->name('api.media.grades.index');
Route::get('/media/grades/{grade}/songs', [MediaLibraryController::class, 'gradeSongs'])->whereNumber('grade')->name('api.media.grades.songs');
Route::get('/media/dhamma-songs', [MediaLibraryController::class, 'dhammaSongs'])->name('api.media.dhamma-songs.index');

Route::get('/media-files/{mediaType}/{mediaId}/{variant?}', MediaFileController::class)
    ->whereIn('mediaType', ['magazine', 'journal', 'cover', 'song'])
    ->whereNumber('mediaId')
    ->name('api.media-files.show');

Route::get('/tot/sections', [TotController::class, 'sections'])->name('api.tot.sections');
Route::get('/tot/profiles', [PublicDirectoryController::class, 'profiles'])->name('api.tot.profiles');
Route::get('/organization-chart', [PublicDirectoryController::class, 'organizationChart'])->name('api.organization-chart');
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
    Route::post('/school-registers', [SchoolRegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('api.school-registers.store');
    Route::get('/user', [AuthController::class, 'currentUser']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
    Route::patch('/notifications/{notification}', [NotificationController::class, 'markRead'])->name('api.notifications.read');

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

    Route::post('/donations', [DonationController::class, 'store'])->middleware('throttle:5,1')->name('api.donations.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('api.orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->whereNumber('order')->name('api.orders.cancel');
    Route::post('/orders/{order}/payment', [OrderController::class, 'submitPayment'])->whereNumber('order')->name('api.orders.payment');
    Route::get('/orders/{order}/payments/{payment}/slip', [PaymentSlipController::class, 'show'])
        ->whereNumber(['order', 'payment'])
        ->name('api.orders.payments.slip');
});
