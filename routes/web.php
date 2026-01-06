<?php

use App\Http\Controllers\JoblistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController; // Pastikan ini ada!
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
use App\Models\Joblist; // Pastikan ada di paling atas
use App\Models\User;    //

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
    Route::get('/job/{id}/applicants', [JoblistController::class, 'showApplicants'])->name('job.applicants');
    Route::patch('/application/{id}/update', [JoblistController::class, 'updateApplicationStatus'])->name('application.update');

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
    
    Route::get('/riwayat-lamaran', [App\Http\Controllers\ApplicationController::class, 'history'])
    ->name('lamaran.history');
    Route::get('/lowongan-kerja', [UserController::class, 'lowongan'])->name('user.lowongan');
});

Route::get('/', function () {
    // 1. Ambil data lowongan
    $jobs = Joblist::where('status', 'Open')->latest()->paginate(8);

    // 2. Hitung Statistik (PASTIKAN 3 BARIS INI ADA)
    $countJobs = Joblist::where('status', 'Open')->count();
    $countEmployer = User::where('role', 'employer')->count();
    $countPelamar = User::where('role', 'user')->count(); // <--- INI YANG HILANG/ERROR

    // 3. Kirim ke view (PASTIKAN SEMUA VARIABEL MASUK COMPACT)
    // Perhatikan: nama view kamu sepertinya 'homepage', bukan 'welcome'
    return view('homepage', compact('jobs', 'countJobs', 'countEmployer', 'countPelamar'));
});

Route::get('/', function () {
    // 1. Ambil Data Lowongan
    $jobs = Joblist::where('status', 'Open')->latest()->paginate(8);

    // 2. Hitung Statistik (Sesuai Logic di UserController)
    $countJobs = Joblist::where('status', 'Open')->count();
    $countEmployer = User::where('role', 'employer')->count();
    
    // --- INI YANG TADI KETINGGALAN/ERROR ---
    $countPelamar = User::where('role', 'user')->count(); 
    // ---------------------------------------

    // 3. Kirim ke View 'homepage'
    // Pastikan 'countPelamar' masuk di dalam kurung compact()
    return view('homepage', compact('jobs', 'countJobs', 'countEmployer', 'countPelamar'));
});

use Illuminate\Support\Facades\Mail; // <--- JANGAN LUPA BARIS INI DI PALING ATAS FILE

Route::get('/test-email', function () {
    try {
        // 1. Kirim Email Raw (Teks Biasa)
        Mail::raw('Halo! Ini adalah email percobaan dari aplikasi Laravel Sunset Hotel.', function ($message) {
            
            // GANTI EMAIL INI DENGAN EMAIL KAMU SENDIRI
            $message->to('wisnurajin82@gmail.com') 
                    ->subject('Cek Koneksi Email Laravel');
        });

        return 'Email berhasil dikirim! Silakan cek Inbox atau folder Spam.';

    } catch (\Exception $e) {
        // Jika gagal, tampilkan pesan error-nya di browser
        return 'Gagal mengirim email. Error: ' . $e->getMessage();
    }
});


require __DIR__.'/auth.php';