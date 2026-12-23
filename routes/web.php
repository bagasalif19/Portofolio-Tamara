<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CredentialController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MetricController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Public Portfolio Routes
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/cv', [PortfolioController::class, 'downloadCv'])->name('portfolio.cv');
Route::post('/contact', [PortfolioController::class, 'storeContact'])->name('portfolio.contact');

// Authentication Routes (Single-owner login only, no public registration)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Dashboard Routes (Protected by auth middleware)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile, Hero & Education
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // About & Skills
    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');

    // Highlight Metrics
    Route::get('/metrics', [MetricController::class, 'index'])->name('metrics.index');
    Route::post('/metrics', [MetricController::class, 'store'])->name('metrics.store');
    Route::put('/metrics/{metric}', [MetricController::class, 'update'])->name('metrics.update');
    Route::delete('/metrics/{metric}', [MetricController::class, 'destroy'])->name('metrics.destroy');

    // Work Experiences
    Route::resource('experiences', ExperienceController::class)->except(['show']);

    // Projects & Case Studies
    Route::resource('projects', ProjectController::class)->except(['show']);

    // Certifications & Organizations
    Route::get('/credentials', [CredentialController::class, 'index'])->name('credentials.index');
    Route::post('/certifications', [CredentialController::class, 'storeCertification'])->name('certifications.store');
    Route::put('/certifications/{certification}', [CredentialController::class, 'updateCertification'])->name('certifications.update');
    Route::delete('/certifications/{certification}', [CredentialController::class, 'destroyCertification'])->name('certifications.destroy');
    Route::post('/organizations', [CredentialController::class, 'storeOrganization'])->name('organizations.store');
    Route::put('/organizations/{organization}', [CredentialController::class, 'updateOrganization'])->name('organizations.update');
    Route::delete('/organizations/{organization}', [CredentialController::class, 'destroyOrganization'])->name('organizations.destroy');

    // Contact Messages Inbox
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{contactMessage}/toggle-read', [ContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::delete('/messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

    // Account & Password Settings
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
});
