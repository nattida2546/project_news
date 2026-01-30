<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\Dean\RequestController;
use App\Http\Controllers\Dean\DashboardController as DeanDashboardController;
use App\Http\Controllers\PublicSite\RequestController as PublicRequestController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Admin\TestMailController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes (ไม่ต้อง login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicNewsController::class, 'index'])->name('public.home');

Route::prefix('news')->name('public.news.')->group(function () {
    Route::get('/', [PublicNewsController::class, 'index'])->name('index');
    Route::get('/{news}', [PublicNewsController::class, 'show'])->name('show');
    Route::get('/category/{category}', [PublicNewsController::class, 'showCategory'])->name('category');
});

Route::get('/archive', [PublicNewsController::class, 'archive'])->name('public.archive');
Route::get('/calendar', [PublicNewsController::class, 'calendar'])->name('public.calendar');
Route::get('/contact', [PublicNewsController::class, 'contact'])->name('public.contact');
Route::get('/search', [PublicNewsController::class, 'search'])->name('public.search');
Route::get('/request-success', [PublicNewsController::class, 'requestSuccess'])->name('public.request-success');

Route::prefix('requests')->name('public.request.')->group(function () {
    Route::get('/create/{dean}', [PublicRequestController::class, 'create'])->name('create');
    Route::post('/store', [PublicRequestController::class, 'store'])->name('store');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ลืมรหัสผ่าน (ไม่ส่งอีเมล)
Route::get('password/reset', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.reset.update');


// เปลี่ยนรหัสผ่าน (ผู้ใช้ล็อกอินแล้ว)
Route::middleware(['auth:employees'])->group(function () {
    Route::get('/password/change', [AuthController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [AuthController::class, 'changePassword'])->name('password.change.post');
});

/*
|--------------------------------------------------------------------------
| Dashboards (เฉพาะ login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:employees'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
    Route::get('/dean/dashboard', [DeanDashboardController::class, 'index'])->name('dean.dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:employees'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('news/category/{category}', [NewsController::class, 'category'])->name('news.category');
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class);
    Route::resource('documents', DocumentController::class)->except(['show','edit','update']);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('summary', [\App\Http\Controllers\Admin\SummaryController::class, 'index'])->name('summary.index');

    // Route ทดสอบส่งอีเมล
    Route::get('test-mail', [TestMailController::class, 'sendTestMail'])->name('test.mail');
});

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:employees'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
    Route::get('news/category/{category}', [\App\Http\Controllers\Employee\NewsController::class, 'category'])->name('news.category');
    Route::resource('news', \App\Http\Controllers\Employee\NewsController::class)->except(['show']);
    Route::resource('banners', \App\Http\Controllers\Employee\BannerController::class);
    Route::get('documents/export', [\App\Http\Controllers\Employee\DocumentController::class, 'export'])->name('documents.export');
    Route::resource('documents', \App\Http\Controllers\Employee\DocumentController::class)->except(['show','edit','update']);
    Route::get('documents/{document}/download', [\App\Http\Controllers\Employee\DocumentController::class, 'download'])->name('documents.download');
    Route::get('summary', [\App\Http\Controllers\Employee\SummaryController::class, 'index'])->name('summary.index');
});

/*
|--------------------------------------------------------------------------
| Dean Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:employees'])->prefix('dean')->name('dean.')->group(function () {
    Route::get('/dashboard', [DeanDashboardController::class, 'index'])->name('dashboard');
    Route::get('requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{id}', [RequestController::class, 'show'])->name('requests.show');
});
