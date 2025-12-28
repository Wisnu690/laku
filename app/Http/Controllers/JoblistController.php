<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Joblist; // Panggil Model Joblist
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JoblistController extends Controller
{
    public function manage()
    {
        // Ambil data joblist milik user yang sedang login, urutkan dari yang terbaru
        $jobs = Joblist::where('user_id', Auth::id())->latest()->get();

        // Kirim data ke view baru (nanti kita buat view-nya)
        return view('employer.kelola', compact('jobs'));
    }
    public function create()
    {
        // Arahkan ke folder 'employer' -> file 'lowongan'
        return view('employer.lowongan');
    }

    public function store(Request $request)
    {
        // 1. VALIDASI
        // Perhatikan: 'image' wajib required karena di database tidak nullable
        $request->validate([
            'title'       => 'required|string|max:255',
            'company'     => 'required|string|max:255',
            'location'    => 'required|string',
            'type'        => 'required', 
            'category'    => 'required',
            'description' => 'required',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. PROSES UPLOAD GAMBAR
        // Karena wajib, kita langsung proses tanpa 'if'
        $imagePath = $request->file('image')->store('loker-images', 'public');

        // 3. SIMPAN KE DATABASE
        Joblist::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'company'     => $request->company,
            'location'    => $request->location,
            'type'        => $request->type,
            'category'    => $request->category,
            'description' => $request->description,
            // Jika salary kosong, biarkan default database ('-') atau ambil dari input
            'salary'      => $request->salary ?? '-',
            'image'       => $imagePath,
            'status'      => 'Open',
        ]);

        return redirect()->back()->with('success', 'Lowongan berhasil diposting!');
    }

    public function edit($id)
{
    $job = Joblist::findOrFail($id);

    // Keamanan: Pastikan yang edit adalah pemilik lowongan
    if ($job->user_id != Auth::id()) {
        abort(403, 'Anda tidak berhak mengedit lowongan ini.');
    }

    return view('employer.edit', compact('job'));
}

    public function update(Request $request, $id)
{
    $job = Joblist::findOrFail($id);

    if ($job->user_id != Auth::id()) {
        abort(403);
    }

    // 1. Validasi (Tambahkan 'status')
    $request->validate([
        'title'       => 'required|string|max:255',
        'company'     => 'required|string|max:255',
        'location'    => 'required|string',
        'type'        => 'required', 
        'category'    => 'required',
        'description' => 'required',
        'status'      => 'required|in:Open,Closed', // <--- TAMBAHKAN INI
        'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
    ]);

    // 2. Cek Gambar (Codingan lama tetap sama)
    if ($request->hasFile('image')) {
        if ($job->image) {
            Storage::disk('public')->delete($job->image);
        }
        $imagePath = $request->file('image')->store('loker-images', 'public');
    } else {
        $imagePath = $job->image;
    }

    // 3. Update Database (Tambahkan 'status')
    $job->update([
        'title'       => $request->title,
        'company'     => $request->company,
        'location'    => $request->location,
        'type'        => $request->type,
        'category'    => $request->category,
        'description' => $request->description,
        'salary'      => $request->salary ?? '-',
        'status'      => $request->status, // <--- TAMBAHKAN INI
        'image'       => $imagePath,
    ]);

    return redirect()->route('joblists.manage')->with('success', 'Lowongan berhasil diperbarui!');
}

public function destroy($id)
{
    $job = Joblist::findOrFail($id);

    // Keamanan: Pastikan yang menghapus adalah pemiliknya
    if ($job->user_id != Auth::id()) {
        abort(403);
    }

    // 1. Hapus gambar dari penyimpanan (biar gak menuh-menuhin server)
    if ($job->image) {
        Storage::disk('public')->delete($job->image);
    }

    // 2. Hapus data dari database
    $job->delete();

    return redirect()->route('joblists.manage')->with('success', 'Lowongan berhasil dihapus.');
}

// Tambahkan function ini di dalam class JoblistController

public function dashboard()
{

    $user = Auth::user();

    // --- LOGIKA KHUSUS ADMIN ---
    if ($user->role === 'admin') {
        
        $totalPelamar = User::where('role', 'user')->count();

        $totalCompany = User::where('role', 'employer')->count();

        $totalLowongan = Joblist::count();

        return view('admin.dashboard', compact('totalPelamar', 'totalCompany', 'totalLowongan'));
    }
    // Ambil User ID yang sedang login
    $userId = Auth::id();

    // Hitung statistik sederhana
    $totalLowongan = Joblist::where('user_id', $userId)->count();
    $lowonganAktif = Joblist::where('user_id', $userId)->where('status', 'Open')->count();
    $lowonganTutup = Joblist::where('user_id', $userId)->where('status', 'Closed')->count();

    return view('employer.dashboard', compact('totalLowongan', 'lowonganAktif', 'lowonganTutup'));
}

public function dataUsers()
{
    // Ambil data dari tabel 'users' dimana kolom 'role' isinya 'user'
    $users = User::where('role', 'user')->latest()->paginate(10);

    // Kirim data ke view 'admin.users'
    return view('admin.pelamar', compact('users'));
}

public function showUser($id)
{
    // Cari user berdasarkan ID, jika tidak ketemu tampilkan 404
    $user = User::findOrFail($id);
    
    // Tampilkan view detail
    return view('admin.detail-user', compact('user'));
}

public function destroyUser($id)
{
    $user = User::findOrFail($id);
    
    // Hapus user
    $user->delete();

    // Kembali ke halaman daftar user dengan pesan sukses
    return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
}

public function dataEmployer() // Nama fungsi tetap (sesuai route), isinya kita rapikan
{
    // Ambil data user dengan role 'employer'
    $employers = User::where('role', 'employer')->latest()->paginate(10);

    // Kirim variable 'employers' ke view
    return view('admin.employer', compact('employers'));
}

public function dataLowongan()
{
    // Ambil data joblist beserta data user pembuatnya
    $lowongans = Joblist::with('user')->latest()->paginate(10);

    return view('admin.lowongan', compact('lowongans'));
}

public function destroyLowongan($id)
{
    $job = Joblist::findOrFail($id);
    
    // Hapus gambar jika ada (opsional, praktik yang baik)
    // if ($job->image) { Storage::delete($job->image); }

    $job->delete();

    return redirect()->route('admin.lowongan')->with('success', 'Lowongan berhasil dihapus.');
}

public function showLowongan($id)
{
    // Cari lowongan berdasarkan ID, beserta data user pembuatnya
    $job = Joblist::with('user')->findOrFail($id);

    return view('admin.lowongan-detail', compact('job'));
}
}