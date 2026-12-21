<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ComingSoonController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\IndustryController;
use App\Http\Controllers\Frontend\LegalController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rise O Solution — Public Website Routes
|--------------------------------------------------------------------------
| High-performance server-rendered routes with clean SEO-friendly URLs.
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Coming Soon / Launch Mode Route
Route::get('/coming-soon', [ComingSoonController::class, 'index'])->name('coming-soon');

// About Us
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Services
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/location/{location?}', [ServiceController::class, 'location'])->name('location');
    Route::get('/{slug}', [ServiceController::class, 'show'])->name('show');
});

// Industries
Route::prefix('industries')->name('industries.')->group(function () {
    Route::get('/', [IndustryController::class, 'index'])->name('index');
    Route::get('/{slug}', [IndustryController::class, 'show'])->name('show');
});

// Portfolio / Case Studies
Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('index');
    Route::get('/{slug}', [ProjectController::class, 'show'])->name('show');
});

// Blog & Insights
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/category/{slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Technical SEO / Crawlers
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Legal Pages
Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms-and-conditions', [LegalController::class, 'terms'])->name('legal.terms');
