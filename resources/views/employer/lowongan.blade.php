@extends('layouts.employer-dashboard')

@section('title', 'Pasang Lowongan - Laku')
@section('page-title', 'Pasang Lowongan Baru')

@section('content')

    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8 border-t-4 border-amber-500">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-stone-800">Form Lowongan Kerja</h2>
            <p class="text-stone-500 text-sm">Lengkapi detail pekerjaan untuk menarik pelamar terbaik.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('joblists.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Posisi Pekerjaan</label>
                    <input type="text" name="title" required placeholder="Contoh: Senior Graphic Designer" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-stone-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Nama Perusahaan</label>
                    <input type="text" name="company" required placeholder="Nama PT / Bisnis" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-stone-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Lokasi Penempatan</label>
                    <input type="text" name="location" required placeholder="Kota / Wilayah" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-stone-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Tipe Pekerjaan</label>
                    <select name="type" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-white">
                        <option value="" disabled selected>Pilih Tipe...</option>
                        <option value="Kontrak">Kontrak</option>
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Magang">Magang</option>
                        <option value="Freelance">Freelance</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Kategori Industri</label>
                    <select name="category" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-white">
                        <option value="IT & Perangkat Lunak">IT & Perangkat Lunak</option>
                        <option value="Desain & Kreatif">Desain & Kreatif</option>
                        <option value="Pemasaran">Pemasaran</option>
                        <option value="Penjualan">Penjualan</option>
                        <option value="Keuangan & Akuntansi">Keuangan & Akuntansi</option>
                        <option value="Administrasi">Administrasi</option>
                        <option value="Layanan Pelanggan">Layanan Pelanggan</option>
                        <option value="Perhotelan">Perhotelan</option>
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Teknik">Teknik</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Kisaran Gaji</label>
                    <input type="text" name="salary" placeholder="Contoh: 4.500.000" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-stone-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Logo / Poster</label>
                    <input type="file" name="image" required accept="image/*" 
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-stone-50 text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-stone-700 mb-2">Deskripsi & Kualifikasi</label>
                <textarea name="description" rows="5" required placeholder="Jelaskan detail pekerjaan..." 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition bg-stone-50"></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="px-8 py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <i class="fas fa-paper-plane mr-2"></i> Posting Sekarang
                </button>
            </div>

        </form>
    </div>

@endsection