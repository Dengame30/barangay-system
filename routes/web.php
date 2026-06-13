<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\BlotterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected Routes (Require Authentication)
Route::middleware('auth')->group(function () {
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resident Routes
    Route::resource('residents', ResidentController::class);

    // Household Routes
    Route::resource('households', HouseholdController::class);

    // Certificate Routes
    Route::resource('certificates', CertificateController::class);
    Route::post('/certificates/{certificate}/approve', [CertificateController::class, 'approve'])
        ->name('certificates.approve');
    Route::post('/certificates/{certificate}/release', [CertificateController::class, 'release'])
        ->name('certificates.release');

    // Blotter Routes
    Route::resource('blotter', BlotterController::class);
    Route::patch('/blotter/{blotter}/status', [BlotterController::class, 'updateStatus'])
        ->name('blotter.updateStatus');
});

// Auth Routes (from Laravel Breeze)
require __DIR__.'/auth.php';