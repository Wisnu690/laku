@extends('layouts.admin-dashboard')

@section('content')
<div class="max-w-5xl mx-auto">
    
    {{-- Tombol Kembali --}}
    <a href="{{ route('admin.lowongan') }}" class="inline-flex items-center text-stone-500 hover:text-stone-800 mb-6 transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Lowongan
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        
        {{-- Header: Judul & Status --}}
        <div class="p-8 border-b border-gray-100 bg-stone-50 flex flex-col md:flex-row justify-between md:items-center gap-4">
            <div class="flex items-start gap-5">
                {{-- Logo / Gambar Lowongan (Kolom: image) --}}
                <div class="w-20 h-20 bg-white rounded-lg border border-gray-200 flex items-center justify-center p-2 shadow-sm overflow-hidden">
                    @if($job->image)
                        <img src="{{ asset('storage/' . $job->image) }}" class="w-full h-full object-contain" alt="Logo">
                    @else
                        <i class="fas fa-briefcase text-3xl text-stone-300"></i>
                    @endif
                </div>
                
                <div>
                    {{-- Judul (Kolom: title) --}}
                    <h1 class="text-2xl font-bold text-stone-800">{{ $job->title }}</h1>
                    
                    {{-- Nama Perusahaan (Kolom: company) --}}
                    <div class="text-stone-500 mt-1 flex items-center gap-2">
                        <i class="fas fa-building text-stone-400"></i> 
                        {{ $job->company }}
                    </div>
                </div>
            </div>

            {{-- Status (Kolom: status) --}}
            <div>
                @if($job->status == 'Open')
                    <span class="px-4 py-2 rounded-full text-sm font-bold bg-green-100 text-green-700 border border-green-200 shadow-sm">
                        ● Open Hiring
                    </span>
                @else
                    <span class="px-4 py-2 rounded-full text-sm font-bold bg-red-100 text-red-700 border border-red-200 shadow-sm">
                        ● Closed
                    </span>
                @endif
            </div>
        </div>

        <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- KOLOM KIRI: Deskripsi Utama --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Deskripsi (Kolom: description) --}}
                <div>
                    <h3 class="text-sm font-bold text-stone-400 uppercase tracking-wider mb-3">Deskripsi Pekerjaan</h3>
                    <div class="prose prose-stone text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $job->description }}
                    </div>
                </div>
                
                {{-- Karena kolom 'requirement' tidak ada di tabel, bagian itu saya hapus --}}

            </div>

            {{-- KOLOM KANAN: Sidebar Info --}}
            <div class="bg-stone-50 p-6 rounded-xl h-fit border border-stone-100">
                <h3 class="font-bold text-stone-800 mb-4 pb-2 border-b border-stone-200">Informasi Singkat</h3>
                
                <ul class="space-y-4">
                    {{-- Gaji (Kolom: salary) --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-green-100 flex items-center justify-center text-green-600 flex-shrink-0">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-stone-500 font-bold uppercase">Gaji Ditawarkan</span>
                            <span class="font-mono font-medium text-stone-800">
                                @if(is_numeric($job->salary))
                                    Rp {{ number_format($job->salary, 0, ',', '.') }}
                                @else
                                    {{ $job->salary }}
                                @endif
                            </span>
                        </div>
                    </li>

                    {{-- Tipe Pekerjaan (Kolom: type) --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-stone-500 font-bold uppercase">Tipe Pekerjaan</span>
                            <span class="font-medium text-stone-800">{{ $job->type }}</span>
                        </div>
                    </li>

                    {{-- Kategori (Kolom: category) --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-purple-100 flex items-center justify-center text-purple-600 flex-shrink-0">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-stone-500 font-bold uppercase">Kategori</span>
                            <span class="font-medium text-stone-800">{{ $job->category }}</span>
                        </div>
                    </li>

                    {{-- Lokasi (Kolom: location) --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-orange-100 flex items-center justify-center text-orange-600 flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-stone-500 font-bold uppercase">Lokasi</span>
                            <span class="font-medium text-stone-800">{{ $job->location }}</span>
                        </div>
                    </li>

                    {{-- Tanggal Posting (Kolom: created_at) --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-gray-200 flex items-center justify-center text-gray-600 flex-shrink-0">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-stone-500 font-bold uppercase">Diposting Pada</span>
                            <span class="font-medium text-stone-800">{{ $job->created_at->format('d F Y') }}</span>
                        </div>
                    </li>
                </ul>

                {{-- Action Delete --}}
                <div class="mt-8 pt-6 border-t border-stone-200">
                     <form action="{{ route('admin.lowongan.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Yakin hapus lowongan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 bg-white border border-red-200 text-red-600 font-semibold rounded-lg hover:bg-red-50 transition shadow-sm">
                            <i class="fas fa-trash mr-2"></i> Hapus Lowongan
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection