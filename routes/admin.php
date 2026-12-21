<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\IndustryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rise O Solution — Admin CMS Routes
|--------------------------------------------------------------------------
| Protected custom administration portal. Prefix: /admin, Route Name: admin.*
*/

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// Authenticated Admin Routes
Route::middleware(['auth', 'admin.auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('root');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CMS Resources & Management
    Route::resource('services', ServiceController::class);
    Route::resource('industries', IndustryController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('posts', BlogPostController::class);

    // Enquiries & Leads Management
    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
    Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Site Settings & SEO
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Admin Profile & Author Identity
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Page Management & Home Section Visibility
    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/home', [PageController::class, 'editHome'])->name('pages.home.edit');
    Route::put('/pages/home', [PageController::class, 'updateHome'])->name('pages.home.update');

    // Supporting CMS & Administrative Stubs
    Route::view('/media', 'admin.placeholder', ['moduleTitle' => 'Media Library', 'stage' => 8])->name('media.index');
    Route::view('/users', 'admin.placeholder', ['moduleTitle' => 'Admin Users & Roles', 'stage' => 4])->name('users.index');
    Route::view('/activity-logs', 'admin.placeholder', ['moduleTitle' => 'Activity Audit Logs', 'stage' => 4])->name('logs.index');
});
