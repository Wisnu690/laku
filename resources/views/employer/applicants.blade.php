@extends('layouts.employer-dashboard')

{{-- Judul Tab Browser --}}
@section('title', 'Pelamar: ' . $job->title) 

{{-- Judul Halaman di Layout (Jika layoutmu mendukung ini) --}}
@section('page-title', 'Detail Pelamar')

@section('content')

    {{-- WRAPPER UTAMA --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- 1. BAGIAN HEADER: Info Job & Statistik --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-start justify-between gap-6">
            
            {{-- Kiri: Judul & Tombol Kembali --}}
            <div class="flex-1">
                <a href="{{ route('joblists.manage') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-yellow-600 transition-colors mb-4 text-sm font-medium">
                    <i class="fas fa-arrow-left"></i> Kembali ke Kelola Lowongan
                </a>

                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $job->title }}</h2>
                
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center gap-1">
                        <i class="fas fa-map-marker-alt text-gray-400"></i> {{ $job->location }}
                    </span>
                    <span class="text-gray-300">|</span>
                    <span class="flex items-center gap-1">
                        <i class="fas fa-briefcase text-gray-400"></i> {{ $job->type }}
                    </span>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('job.show', $job->id) }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-1">
                        Lihat Detail Lowongan <i class="fas fa-external-link-alt text-xs"></i>
                    </a>
                </div>
            </div>

            {{-- Kanan: Statistik Card --}}
            <div class="flex gap-4">
                {{-- Total --}}
                <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm min-w-[120px] text-center">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total</span>
                    <span class="text-3xl font-bold text-gray-800">{{ $job->applications->count() }}</span>
                </div>
                {{-- Pending --}}
                <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-100 shadow-sm min-w-[120px] text-center">
                    <span class="block text-xs font-bold text-yellow-600 uppercase tracking-wider mb-1">Pending</span>
                    
                    {{-- PERBAIKAN: Gunakan whereIn untuk mendeteksi 'Pending' (besar) ATAU 'pending' (kecil) --}}
                    <span class="text-3xl font-bold text-yellow-700">
                        {{ $job->applications->whereIn('status', ['Pending', 'pending'])->count() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- 2. ALERT SUKSES (Jika ada update status) --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-sm flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        {{-- 3. TABEL PELAMAR --}}
        <div class="bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kandidat</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Apply</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">CV / Resume</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status Saat Ini</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($job->applications as $app)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            
                            {{-- Kolom 1: Kandidat --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">

                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                            {{ substr($app->user->name ?? 'User', 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $app->user->name ?? 'User Terhapus' }}</div>
                                        <div class="text-sm text-gray-500">{{ $app->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>


                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600">
                                    <i class="far fa-calendar-alt mr-1 text-gray-400"></i>
                                    {{ $app->created_at->format('d M Y') }}
                                </span>
                            </td>


                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($app->cv_resume)
                                    <a href="{{ asset('storage/' . $app->cv_resume) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 border border-blue-200 text-xs font-medium rounded-full text-blue-700 bg-blue-50 hover:bg-blue-100 transition-colors">
                                         Lihat CV
                                    </a>
                                @else
                                    <span class="text-gray-400 italic text-sm">Tidak ada file</span>
                                @endif
                            </td>


                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'Pending' => 'bg-gray-100 text-gray-600 border-gray-200',
                                        'Interview' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'Accepted' => 'bg-green-100 text-green-700 border-green-200',
                                        'Rejected' => 'bg-red-100 text-red-700 border-red-200',
                                    ];
                                    $currentClass = $statusClasses[$app->status] ?? $statusClasses['Pending'];
                                @endphp
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $currentClass }}">
                                    {{ $app->status }}
                                </span>
                            </td>

                            {{-- Kolom 5: Form Aksi --}}
                           <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('application.update', $app->id) }}" method="POST" class="flex items-center justify-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    
                                    {{-- Dropdown Simple (Tanpa Custom Icon yang bikin double) --}}
                                    <select name="status" class="bg-white border border-gray-300 text-gray-700 py-1.5 pl-3 pr-8 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 cursor-pointer shadow-sm">
                                        <option value="Pending" {{ $app->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Interview" {{ $app->status == 'Interview' ? 'selected' : '' }}>Interview</option>
                                        <option value="Accepted" {{ $app->status == 'Accepted' ? 'selected' : '' }}>Terima</option>
                                        <option value="Rejected" {{ $app->status == 'Rejected' ? 'selected' : '' }}>Tolak</option>
                                    </select>

                                    {{-- Tombol Save --}}
                                    <button type="submit" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Simpan Perubahan">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        {{-- State Kosong --}}
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="bg-gray-50 rounded-full p-4 mb-3">
                                        <i class="fas fa-user-friends text-3xl text-gray-300"></i>
                                    </div>
                                    <h3 class="text-gray-900 font-medium mb-1">Belum ada pelamar</h3>
                                    <p class="text-gray-500 text-sm">Belum ada pelamar di lowongan ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Footer Tabel (Opsional) --}}
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                <p class="text-xs text-gray-500 italic">
                    * Pastikan untuk menghubungi kandidat sebelum mengubah status menjadi "Interview" atau "Accepted".
                </p>
            </div>
        </div>

    </div>

@endsection