<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DhammaSongController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\DonationReviewController;
use App\Http\Controllers\Admin\DonationSlipController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\GradeSongController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\MagazinesJournalsController;
use App\Http\Controllers\Admin\ManagementAccountController;
use App\Http\Controllers\Admin\ManagementAuthController;
use App\Http\Controllers\Admin\NormalUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\OrganizationChartController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\PaymentSlipController;
use App\Http\Controllers\Admin\ProductImageOptimizationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SchoolRegisterController;
use App\Http\Controllers\Admin\TotGradeController;
use App\Http\Controllers\Admin\TotLessonController;
use App\Http\Controllers\Admin\TotProfileController;
use App\Http\Controllers\Admin\TrafficLogController;
use App\Http\Controllers\Api\DonationSlipPreviewController;
use App\Http\Controllers\DonationCertificateController;
use App\Http\Controllers\ProductImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product-images/{sourceHash}/{variant}-{fileHash}.webp', ProductImageController::class)
    ->where(['sourceHash' => '[a-f0-9]{64}', 'fileHash' => '[a-f0-9]{64}'])
    ->whereIn('variant', ['thumbnail', 'display', 'zoom'])
    ->withoutMiddleware('web')
    ->name('product-images.show');

Route::get('/certificates/donations/{certificate}', [DonationCertificateController::class, 'show'])
    ->middleware('signed')->name('certificates.donations.show');
Route::get('/certificates/donations/{certificate}/download', [DonationCertificateController::class, 'download'])
    ->middleware('signed')->name('certificates.donations.download');
Route::get('/certificates/donations/{donation}/slip', DonationSlipPreviewController::class)
    ->middleware('signed')->name('certificates.donations.slip');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [ManagementAuthController::class, 'create'])->name('login');
    Route::post('/login', [ManagementAuthController::class, 'store'])->name('login.store');

    Route::middleware('auth:management')->group(function () {
        Route::post('/logout', [ManagementAuthController::class, 'destroy'])->name('logout');

        Route::get('/school-registers', [SchoolRegisterController::class, 'index'])
            ->middleware('permission:school-registers.view')
            ->name('school-registers.index');
        Route::get('/school-registers/{submission}/signature', [SchoolRegisterController::class, 'signature'])
            ->whereNumber('submission')
            ->middleware('permission:school-registers.view')
            ->name('school-registers.signature');
        Route::get('/school-registers/{submission}', [SchoolRegisterController::class, 'show'])
            ->whereNumber('submission')
            ->middleware('permission:school-registers.view')
            ->name('school-registers.show');

        Route::get('/analytics/ips', TrafficLogController::class)
            ->middleware(['permission:analytics.view', 'permission:traffic-ips.view'])
            ->name('traffic-logs.index');

        Route::get('/', DashboardController::class)
            ->middleware('permission:analytics.view|users.view|management-accounts.view|roles.view|items.view|categories.view|orders.view|donations.view|payment-methods.view|announcements.view|activities.view|tot-grades.view|tot-lessons.view|tot-profiles.view|organization-chart.view|media-magazines.view|media-grades.view|media-grade-songs.view|media-dhamma-songs.view|school-registers.view')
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

        Route::get('/donations', [DonationController::class, 'index'])->middleware('permission:donations.view')->name('donations.index');
        Route::get('/donations/{donation}/slip', [DonationSlipController::class, 'show'])->whereNumber('donation')->middleware('permission:donations.view')->name('donations.slip');
        Route::post('/donations/{donation}/approve', [DonationReviewController::class, 'approve'])->whereNumber('donation')->middleware('permission:donations.approve')->name('donations.approve');
        Route::post('/donations/{donation}/reject', [DonationReviewController::class, 'reject'])->whereNumber('donation')->middleware('permission:donations.reject')->name('donations.reject');
        Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])->whereNumber('donation')->middleware('permission:donations.delete')->name('donations.destroy');
        Route::get('/donations/{donation}', [DonationController::class, 'show'])->whereNumber('donation')->middleware('permission:donations.view')->name('donations.show');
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
        Route::post('/items/image-optimization/scan', [ProductImageOptimizationController::class, 'scan'])
            ->middleware('permission:items.update')
            ->name('items.image-optimization.scan');
        Route::get('/items/image-optimization/pending', [ProductImageOptimizationController::class, 'pending'])
            ->middleware('permission:items.update|items.create')
            ->name('items.image-optimization.pending');
        Route::post('/items/image-optimization/{optimization}', [ProductImageOptimizationController::class, 'process'])
            ->whereNumber('optimization')
            ->middleware('permission:items.update|items.create')
            ->name('items.image-optimization.process');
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
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])
            ->whereNumber('item')
            ->middleware('permission:items.delete')
            ->name('items.destroy');
        Route::get('/items/{item}', [ItemController::class, 'show'])
            ->whereNumber('item')
            ->middleware('permission:items.view')
            ->name('items.show');

        Route::get('/categories', [CategoryController::class, 'index'])->middleware('permission:categories.view')->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->middleware('permission:categories.create')->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->middleware('permission:categories.create')->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->whereNumber('category')->middleware('permission:categories.update')->name('categories.edit');
        Route::patch('/categories/{category}', [CategoryController::class, 'update'])->whereNumber('category')->middleware('permission:categories.update')->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->whereNumber('category')->middleware('permission:categories.delete')->name('categories.destroy');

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
        Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.delete')
            ->name('payment-methods.destroy');
        Route::get('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'show'])
            ->whereNumber('paymentMethod')
            ->middleware('permission:payment-methods.view')
            ->name('payment-methods.show');

        Route::prefix('tot/profiles')->name('tot.profiles.')->group(function (): void {
            Route::get('/', [TotProfileController::class, 'index'])->middleware('permission:tot-profiles.view')->name('index');
            Route::get('/create', [TotProfileController::class, 'create'])->middleware('permission:tot-profiles.create')->name('create');
            Route::post('/', [TotProfileController::class, 'store'])->middleware('permission:tot-profiles.create')->name('store');
            Route::post('/order/{type}', [TotProfileController::class, 'reorder'])->middleware('permission:tot-profiles.reorder')->name('reorder');
            Route::get('/{profile}/edit', [TotProfileController::class, 'edit'])->whereNumber('profile')->middleware('permission:tot-profiles.update')->name('edit');
            Route::patch('/{profile}', [TotProfileController::class, 'update'])->whereNumber('profile')->middleware('permission:tot-profiles.update')->name('update');
            Route::delete('/{profile}', [TotProfileController::class, 'destroy'])->whereNumber('profile')->middleware('permission:tot-profiles.delete')->name('destroy');
        });

        Route::prefix('organization-chart')->name('organization-chart.')->group(function (): void {
            Route::get('/', [OrganizationChartController::class, 'index'])->middleware('permission:organization-chart.view')->name('index');
            Route::get('/groups/create', [OrganizationChartController::class, 'createGroup'])->middleware('permission:organization-chart.create')->name('groups.create');
            Route::post('/groups', [OrganizationChartController::class, 'storeGroup'])->middleware('permission:organization-chart.create')->name('groups.store');
            Route::post('/groups/order', [OrganizationChartController::class, 'reorderGroups'])->middleware('permission:organization-chart.reorder')->name('groups.reorder');
            Route::get('/groups/{group}/edit', [OrganizationChartController::class, 'editGroup'])->whereNumber('group')->middleware('permission:organization-chart.update')->name('groups.edit');
            Route::patch('/groups/{group}', [OrganizationChartController::class, 'updateGroup'])->whereNumber('group')->middleware('permission:organization-chart.update')->name('groups.update');
            Route::delete('/groups/{group}', [OrganizationChartController::class, 'destroyGroup'])->whereNumber('group')->middleware('permission:organization-chart.delete')->name('groups.destroy');
            Route::get('/groups/{group}/members/create', [OrganizationChartController::class, 'createMember'])->whereNumber('group')->middleware('permission:organization-chart.create')->name('members.create');
            Route::post('/groups/{group}/members/order', [OrganizationChartController::class, 'reorderMembers'])->whereNumber('group')->middleware('permission:organization-chart.reorder')->name('members.reorder');
            Route::post('/members', [OrganizationChartController::class, 'storeMember'])->middleware('permission:organization-chart.create')->name('members.store');
            Route::get('/members/{member}/edit', [OrganizationChartController::class, 'editMember'])->whereNumber('member')->middleware('permission:organization-chart.update')->name('members.edit');
            Route::patch('/members/{member}', [OrganizationChartController::class, 'updateMember'])->whereNumber('member')->middleware('permission:organization-chart.update')->name('members.update');
            Route::delete('/members/{member}', [OrganizationChartController::class, 'destroyMember'])->whereNumber('member')->middleware('permission:organization-chart.delete')->name('members.destroy');
        });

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
        Route::delete('/users/{user}', [NormalUserController::class, 'destroy'])
            ->whereNumber('user')
            ->middleware('permission:users.delete')
            ->name('users.destroy');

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
            Route::get('/magazines-journals', [MagazinesJournalsController::class, 'index'])->middleware('permission:media-magazines.view')->name('magazines.index');
            Route::get('/magazines-journals/create', [MagazinesJournalsController::class, 'create'])->middleware('permission:media-magazines.create')->name('magazines.create');
            Route::post('/magazines-journals', [MagazinesJournalsController::class, 'store'])->middleware('permission:media-magazines.create')->name('magazines.store');
            Route::get('/magazines-journals/{magazineIssue}/edit', [MagazinesJournalsController::class, 'edit'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.update')->name('magazines.edit');
            Route::patch('/magazines-journals/{magazineIssue}', [MagazinesJournalsController::class, 'update'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.update')->name('magazines.update');
            Route::post('/magazines-journals/{magazineIssue}/publication', [MagazinesJournalsController::class, 'updateStatus'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.publish')->name('magazines.publication');
            Route::post('/magazines-journals/{magazineIssue}/reorder', [MagazinesJournalsController::class, 'reorder'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.reorder')->name('magazines.reorder');
            Route::get('/magazines-journals/{magazineIssue}/pdf', [MagazinesJournalsController::class, 'preview'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.view')->name('magazines.pdf');
            Route::delete('/magazines-journals/{magazineIssue}', [MagazinesJournalsController::class, 'destroy'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.delete')->name('magazines.destroy');
            Route::get('/magazines-journals/{magazineIssue}', [MagazinesJournalsController::class, 'show'])->whereNumber('magazineIssue')->middleware('permission:media-magazines.view')->name('magazines.show');

            Route::get('/grades', [GradeSongController::class, 'index'])->middleware('permission:media-grades.view|media-grade-songs.view')->name('grades.index');
            Route::post('/grades', [GradeController::class, 'store'])->middleware('permission:media-grades.create')->name('grades.store');
            Route::patch('/grades/{grade}', [GradeController::class, 'update'])->whereNumber('grade')->middleware('permission:media-grades.update')->name('grades.update');
            Route::post('/grades/{grade}/activation', [GradeController::class, 'updateStatus'])->whereNumber('grade')->middleware('permission:media-grades.activate')->name('grades.activation');
            Route::post('/grades/{grade}/reorder', [GradeController::class, 'reorder'])->whereNumber('grade')->middleware('permission:media-grades.reorder')->name('grades.reorder');
            Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->whereNumber('grade')->middleware('permission:media-grades.delete')->name('grades.destroy');

            Route::get('/grade-songs', [GradeSongController::class, 'index'])->middleware('permission:media-grades.view|media-grade-songs.view')->name('grade-songs.index');
            Route::post('/grade-songs', [GradeSongController::class, 'store'])->middleware('permission:media-grade-songs.create')->name('grade-songs.store');
            Route::patch('/grade-songs/{songTrack}', [GradeSongController::class, 'update'])->whereNumber('songTrack')->middleware('permission:media-grade-songs.update')->name('grade-songs.update');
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
