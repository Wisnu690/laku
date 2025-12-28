@extends('layouts.employer-dashboard')

@section('title', 'Edit Lowongan - Laku')
@section('page-title', 'Edit Lowongan')

@section('content')

<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8 border-t-4 border-blue-500">
    
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-stone-800">Edit Data Lowongan</h2>
        <a href="{{ route('joblists.manage') }}" class="text-sm text-stone-500 hover:text-stone-800 underline">Kembali</a>
    </div>

    <form action="{{ route('joblists.update', $job->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="col-span-2">
                <label class="block text-sm font-semibold text-stone-700 mb-2">Posisi Pekerjaan</label>
                <input type="text" name="title" value="{{ old('title', $job->title) }}" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none transition bg-stone-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Nama Perusahaan</label>
                <input type="text" name="company" value="{{ old('company', $job->company) }}" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none transition bg-stone-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $job->location) }}" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none transition bg-stone-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Tipe Pekerjaan</label>
                <select name="type" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none bg-white">
                    @foreach(['Kontrak', 'Full-time', 'Part-time', 'Magang', 'Freelance'] as $t)
                        <option value="{{ $t }}" {{ $job->type == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Kategori</label>
                <select name="category" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none bg-white">
                    @foreach(['IT & Perangkat Lunak', 'Desain & Kreatif', 'Pemasaran', 'Penjualan', 'Keuangan & Akuntansi', 'Administrasi', 'Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ $job->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Kisaran Gaji</label>
                <input type="text" name="salary" value="{{ old('salary', $job->salary) }}" 
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none transition bg-stone-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Status Lowongan</label>
                <select name="status" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none bg-white">
                    <option value="Open" {{ $job->status == 'Open' ? 'selected' : '' }}>Open (Tayang)</option>
                    <option value="Closed" {{ $job->status == 'Closed' ? 'selected' : '' }}>Closed (Tutup)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
                <p class="text-xs text-stone-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-stone-700 mb-2">Deskripsi</label>
            <textarea name="description" rows="5" required 
                class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-blue-500 outline-none transition bg-stone-50">{{ old('description', $job->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-lg transition">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

@endsection