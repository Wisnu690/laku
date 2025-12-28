<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman form edit profile.
     */
    public function edit()
    {
        // Mengambil data user yang sedang login beserta data profil-nya
        $user = Auth::user()->load('profile');
        
        // Mengirim data $user ke view
        return view('user.profile', compact('user'));
    }

    /**
     * Memproses penyimpanan data update profile.
     */
    public function update(Request $request)
    {
        // 1. Ambil User yang sedang login
        $user = Auth::user();

        // 2. Validasi Input dari Form
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'avatar'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'cv_path' => 'nullable|mimes:pdf|max:2048', // Max 2MB, Wajib PDF
        ]);

        // 3. Update Data Utama (Tabel: users)
        // Kita hanya update 'name' karena email biasanya tidak boleh ganti sembarangan
        $user->update([
            'name' => $request->name
        ]);

        // 4. Siapkan Data untuk Tabel Profil (Tabel: user_profiles)
        // Kita ambil data phone dulu
        $profileData = [
            'phone' => $request->phone,
        ];

        // 5. Cek & Proses Upload Foto (Avatar)
        if ($request->hasFile('avatar')) {
            // Hapus file lama jika ada (Cek dulu apakah user punya profile dan avatar sebelumnya)
            if ($user->profile && $user->profile->avatar) {
                Storage::disk('public')->delete($user->profile->avatar);
            }
            // Simpan file baru ke folder 'avatars'
            $profileData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // 6. Cek & Proses Upload CV
        if ($request->hasFile('cv_path')) {
            // Hapus file lama jika ada
            if ($user->profile && $user->profile->cv_path) {
                Storage::disk('public')->delete($user->profile->cv_path);
            }
            // Simpan file baru ke folder 'resumes'
            $profileData['cv_path'] = $request->file('cv_path')->store('resumes', 'public');
        }

        // 7. Simpan ke Database (Magic Function: updateOrCreate)
        // Fungsi ini pintar: Kalau data profil user ini sudah ada -> Di-update.
        // Kalau belum ada (user baru) -> Dibuatkan baris baru.
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id], // Kunci pencarian (WHERE user_id = ...)
            $profileData              // Data yang mau disimpan
        );

        // 8. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}