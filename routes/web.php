<?php

use App\Http\Controllers\JoblistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController; // Pastikan ini ada!
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('homepage');
});

// === PERBAIKAN 1: ROUTE UTAMA (PENGATUR LALU LINTAS) ===
// Arahkan /dashboard ke UserController untuk dicek rolenya
Route::get('/dashboard', [UserController::class, 'dashboardRedirect'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// === ROUTE STANDARD PROFILE (BAWAAN LARAVEL) ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// === ROUTE ADMIN & EMPLOYER ===
Route::middleware(['auth'])->group(function () {

    // Dashboard Khusus
    Route::get('/employer/dashboard', [JoblistController::class, 'dashboard'])->name('employer.dashboard');
    Route::get('/admin/dashboard', [JoblistController::class, 'dashboard'])->name('admin.dashboard'); // Nanti sebaiknya AdminController

    // EMPLOYER: Kelola Lowongan
    Route::get('/employer/pasang-lowongan', [JoblistController::class, 'create'])->name('joblists.create');
    Route::post('/joblists', [JoblistController::class, 'store'])->name('joblists.store');
    Route::get('/employer/kelola-lowongan', [JoblistController::class, 'manage'])->name('joblists.manage');
    Route::get('/joblists/{id}/edit', [JoblistController::class, 'edit'])->name('joblists.edit');
    Route::put('/joblists/{id}', [JoblistController::class, 'update'])->name('joblists.update');
    Route::delete('/joblists/{id}', [JoblistController::class, 'destroy'])->name('joblists.destroy');

    // ADMIN: Kelola User & Data
    Route::get('/admin/users', [JoblistController::class, 'dataUsers'])->name('admin.users');
    Route::get('/admin/users/{id}', [JoblistController::class, 'showUser'])->name('admin.users.show');
    Route::delete('/admin/users/{id}', [JoblistController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/admin/employer', [JoblistController::class, 'dataEmployer'])->name('admin.employer');
    Route::get('/admin/lowongan', [JoblistController::class, 'dataLowongan'])->name('admin.lowongan');
    Route::delete('/admin/lowongan/{id}', [JoblistController::class, 'destroyLowongan'])->name('admin.lowongan.destroy');
    Route::get('/admin/lowongan/{id}', [JoblistController::class, 'showLowongan'])->name('admin.lowongan.show');
});


// === PERBAIKAN 2: ROUTE KHUSUS USER / PELAMAR (BARU) ===
Route::middleware(['auth'])->group(function () {
    // Halaman Dashboard User (List Lowongan)
    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    
    // Halaman Profile & Upload CV
    Route::get('/my-profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/my-profile', [UserController::class, 'updateProfile'])->name('user.profile.update');

    Route::get('/loker/{id}', [UserController::class, 'show'])->name('job.show');

    Route::post('/loker/{id}/apply', [ApplicationController::class, 'store'])->name('loker.apply');
});



require __DIR__.'/auth.php';