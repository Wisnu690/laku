<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use App\Models\Joblist;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationNotification;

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
    public function history()
    {
        $userID = Auth::id();

        // Ambil data lamaran milik user yang login
        // 'with('job')' itu teknik Eager Loading biar kita bisa ambil Judul Pekerjaan dari tabel sebelah
        $applications = Application::where('user_id', $userID)
                                ->with('job') 
                                ->latest()
                                ->get();

        return view('user.history', compact('applications'));
    }

    public function update(Request $request, $id)
    {
        $application = Application::findOrFail($id);
    
        // ... validasi & save ...
        $application->status = $request->status;
        $application->save();

        dd($application->user);
        
        if ($application->user && $application->user->email) {
            dd("Masuk ke proses kirim email ke: " . $application->user->email); // <--- HAPUS KOMEN INI
            // Kirim email menggunakan Mailable yang baru kita buat
            Mail::to($application->user->email)->send(new ApplicationNotification($application));
        }

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Status berhasil diperbarui dan notifikasi email sudah dikirim ke pelamar!');
    }
}