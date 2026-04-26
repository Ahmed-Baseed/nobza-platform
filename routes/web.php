<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// SaaS Marketing Home
Route::get('/', [LandingController::class, 'index'])->name('home');

// Public Portfolio Routes (Tenant-scoped by slug)
Route::prefix('p/{tenant:slug}')->middleware(['tenant'])->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/project/{slug}', [PortfolioController::class, 'showProject'])->name('portfolio.show');
    Route::post('/contact', [PortfolioController::class, 'submitContact'])->name('portfolio.contact');
});

// Authentication routes (Filament handles dashboard/admin auth)
// But we might want some custom redirects or handling for the root /dashboard path
Route::get('/dashboard', function () {
    return redirect('/dashboard/login');
})->name('login');
