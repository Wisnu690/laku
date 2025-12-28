<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Joblist;
use App\Models\UserProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // === FUNGSI PENGATUR LALU LINTAS (Dipanggil saat akses /dashboard) ===
    public function dashboardRedirect()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        elseif ($user->role === 'employer') {
            return redirect()->route('employer.dashboard');
        } 
        else {
            // User Biasa (Pelamar) dilempar ke dashboard user
            return redirect()->route('user.dashboard');
        }
    }

    // === HALAMAN UTAMA USER (List Lowongan) ===
    // Diakses lewat: /user/dashboard
    public function index()
    {
        
        // Ambil lowongan yang statusnya 'Open'
        $jobs = Joblist::where('status', 'Open')->latest()->paginate(8);
        // 2. HITUNG STATISTIK (HIGHLIGHT)
        // Hitung lowongan yang statusnya 'Open'
        $countJobs = Joblist::where('status', 'Open')->count();
        
        // Hitung user yang rolenya 'employer'
        $countEmployer = User::where('role', 'employer')->count();
        
        // Hitung user yang rolenya 'user' (pelamar)
        $countPelamar = User::where('role', 'user')->count();

        // 3. Kirim semua variabel ke view
        return view('user.dashboard', compact('jobs', 'countJobs', 'countEmployer', 'countPelamar'));
            // Pastikan file viewnya ada di: resources/views/user/dashboard.blade.php
    }

    // === HALAMAN EDIT PROFIL & CV ===
    public function profile()
    {
        $user = Auth::user();
        $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);
        return view('user.profile', compact('user', 'profile'));
    }

    // === PROSES SIMPAN PROFIL ===
    public function updateProfile(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'cv_path' => 'nullable|mimes:pdf|max:2048', 
            'avatar' => 'nullable|image|max:1024',
        ]);

        $user = Auth::user();
        $profile = $user->profile; 

        // Update Phone
        $profile->phone = $request->phone;

        // Update Avatar
        if ($request->hasFile('avatar')) {
            if ($profile->avatar) Storage::disk('public')->delete($profile->avatar);
            $profile->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // Update CV
        if ($request->hasFile('cv_path')) {
            if ($profile->cv_path) Storage::disk('public')->delete($profile->cv_path);
            $profile->cv_path = $request->file('cv_path')->store('cvs', 'public');
        }

        $profile->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function show($id)
    {
        // Cari lowongan berdasarkan ID, kalau tidak ketemu akan otomatis 404
        $job = Joblist::findOrFail($id);

        // Tampilkan view detail
        return view('user.show', compact('job'));
    }
}