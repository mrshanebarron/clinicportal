<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => redirect('/login'));

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Clinic routes
    Route::middleware('role:clinic')->prefix('clinic')->group(function () {
        Route::get('/sections', [ClinicController::class, 'sections'])->name('clinic.sections');
        Route::get('/sections/{section}', [ClinicController::class, 'editSection'])->name('clinic.section.edit');
        Route::post('/sections/{section}', [ClinicController::class, 'saveSection'])->name('clinic.section.save');
    });

    // Admin routes
    Route::middleware('role:super_admin')->prefix('admin')->group(function () {
        Route::get('/clinics', [AdminController::class, 'clinics'])->name('admin.clinics');
        Route::get('/clinics/create', [AdminController::class, 'createClinic'])->name('admin.clinics.create');
        Route::post('/clinics', [AdminController::class, 'storeClinic'])->name('admin.clinics.store');
        Route::get('/clinics/{clinic}', [AdminController::class, 'viewClinic'])->name('admin.clinic');
        Route::get('/clinics/{clinic}/sections/{section}', [AdminController::class, 'editClinicSection'])->name('admin.clinic.section.edit');
        Route::post('/clinics/{clinic}/sections/{section}', [AdminController::class, 'saveClinicSection'])->name('admin.clinic.section.save');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/sections', [AdminController::class, 'sections'])->name('admin.sections');
    });
});
