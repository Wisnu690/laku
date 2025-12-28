<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use App\Models\Joblist; // <-- Pastikan ini sesuai nama Model Job kamu

class ApplicationController extends Controller
{
    public function store(Request $request, $id)
    {
        $user = Auth::user();

        // 1. Cek User Login
        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Cek apakah User punya Profile & CV
        // Kita pakai relasi 'profile' yang sudah kita perbaiki sebelumnya
        if (!$user->profile || empty($user->profile->cv_path)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Waduh, kamu belum upload CV! Lengkapi profil dulu ya sebelum melamar.');
        }

        // 3. Cek apakah sudah pernah melamar di lowongan ini?
        $existing = Application::where('user_id', $user->id)
                               ->where('joblist_id', $id) // <-- Pakai joblist_id
                               ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Kamu sudah pernah melamar pekerjaan ini sebelumnya.');
        }

        // 4. Simpan Lamaran (Auto-Copy CV dari Profile)
        Application::create([
            'user_id'     => $user->id,
            'joblist_id'  => $id,                 // ID dari URL
            'cv_resume'   => $user->profile->cv_path, // COPY path CV dari profil
            'message'     => 'Saya sangat tertarik dengan posisi ini.', // Default message (bisa dikosongkan kalau mau)
            'status'      => 'pending',
        ]);

        return redirect()->back()->with('success', 'Lamaran berhasil dikirim! Good luck!');
    }
}