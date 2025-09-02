<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PricingController;
use App\Http\Controllers\Dashboard\AnalyticsController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\OnboardingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Onboarding Routes (Only accessible when not installed)
Route::middleware('installation.check')->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::get('/onboarding/step', [OnboardingController::class, 'getCurrentStep'])->name('onboarding.step');
    Route::post('/onboarding/test-database', [OnboardingController::class, 'testDatabase'])->name('onboarding.test-database');
    Route::post('/onboarding/configure-database', [OnboardingController::class, 'configureDatabase'])->name('onboarding.configure-database');
    Route::post('/onboarding/create-admin', [OnboardingController::class, 'createAdmin'])->name('onboarding.create-admin');
    Route::post('/onboarding/create-tenant', [OnboardingController::class, 'createTenant'])->name('onboarding.create-tenant');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');
});

// Redirect to onboarding if not installed
Route::get('/install', function () {
    if (!file_exists(storage_path('app/installed.lock'))) {
        return redirect('/onboarding');
    }
    return redirect('/');
})->name('install');

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('installation.check');
Route::get('/features', [HomeController::class, 'features'])->name('features')->middleware('installation.check');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing')->middleware('installation.check');
Route::get('/about', [HomeController::class, 'about'])->name('about')->middleware('installation.check');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact')->middleware('installation.check');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('installation.check');
Route::post('/login', [AuthController::class, 'login'])->middleware('installation.check');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('installation.check');
Route::post('/register', [AuthController::class, 'register'])->middleware('installation.check');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('installation.check');

// Protected routes
Route::middleware(['auth', 'tenant', 'installation.check'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/agents', [DashboardController::class, 'agents'])->name('agents');
    Route::get('/billing', [DashboardController::class, 'billing'])->name('billing');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    
    // Analytics routes
    Route::prefix('dashboard/analytics')->name('dashboard.analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/workflows', [AnalyticsController::class, 'workflows'])->name('workflows');
        Route::get('/models', [AnalyticsController::class, 'models'])->name('models');
        Route::get('/costs', [AnalyticsController::class, 'costs'])->name('costs');
        Route::get('/export', [AnalyticsController::class, 'export'])->name('export');
    });
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin', 'installation.check'])->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    Route::get('/tenants', [\App\Http\Controllers\AdminController::class, 'tenants'])->name('tenants');
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
    
    // Admin Analytics routes
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AdminAnalyticsController::class, 'index'])->name('index');
        Route::get('/revenue', [AdminAnalyticsController::class, 'revenue'])->name('revenue');
        Route::get('/tenants', [AdminAnalyticsController::class, 'tenants'])->name('tenants');
        Route::get('/performance', [AdminAnalyticsController::class, 'performance'])->name('performance');
        Route::get('/export', [AdminAnalyticsController::class, 'export'])->name('export');
    });
    
    Route::get('/features', [\App\Http\Controllers\AdminController::class, 'features'])->name('features');
    Route::get('/support', [\App\Http\Controllers\AdminController::class, 'support'])->name('support');
});
