@extends('layouts.admin-dashboard')

@section('content')

{{-- Container Utama --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    {{-- Header Tabel --}}
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-stone-50">
        <div>
            <h3 class="text-lg font-bold text-stone-800">Daftar Lowongan Kerja</h3>
            <p class="text-sm text-stone-500">Total: {{ $lowongans->total() }} Lowongan Terpasang</p>
        </div>
    
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-100 text-stone-600 text-sm uppercase tracking-wider">
                    <th class="p-4 font-semibold border-b">Lowongan</th>
                    <th class="p-4 font-semibold border-b">Kategori & Tipe</th>
                    <th class="p-4 font-semibold border-b">Gaji</th>
                    <th class="p-4 font-semibold border-b">Status</th>
                    <th class="p-4 font-semibold border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-stone-700">
                @forelse($lowongans as $job)
                <tr class="hover:bg-stone-50 transition">
                    
                    {{-- Kolom 1: Judul & Gambar --}}
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            {{-- Gambar Job/Logo --}}
                            @if($job->image)
                                <img src="{{ asset('storage/' . $job->image) }}" class="w-10 h-10 rounded object-cover border border-stone-200" alt="Logo">
                            @else
                                <div class="w-10 h-10 rounded bg-stone-200 flex items-center justify-center text-stone-400 border border-stone-300">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            
                            <div>
                                <div class="font-bold text-stone-800">{{ $job->title }}</div>
                                {{-- Mengambil nama user (company) via relasi --}}
                                <div class="text-xs text-stone-500">
                                    <i class="fas fa-building mr-1"></i> {{ $job->user->name ?? 'Unknown' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Kolom 2: Kategori & Tipe --}}
                    <td class="p-4">
                        <div class="font-medium text-stone-700">{{ $job->category ?? '-' }}</div>
                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-stone-100 text-stone-500 mt-1 border border-stone-200">
                            {{ $job->type }}
                        </span>
                    </td>

                    {{-- Kolom 3: Gaji --}}
                    <td class="p-4 font-mono text-stone-600">
                        Rp {{ number_format((float)$job->salary, 0, ',', '.') }}
                    </td>

                    {{-- Kolom 4: Status --}}
                    <td class="p-4">
                        @if($job->status == 'Open')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                Open
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                Closed
                            </span>
                        @endif
                    </td>

                    {{-- Kolom 5: Aksi --}}
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Di dalam file lowongan.blade.php bagian tabel --}}
                            <a href="{{ route('admin.lowongan.show', $job->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded hover:bg-blue-100 transition" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.lowongan.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Yakin hapus lowongan {{ $job->title }}?');">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-100 transition" title="Hapus Lowongan">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-stone-400">
                        <div class="mb-2"><i class="fas fa-clipboard-list text-4xl opacity-50"></i></div>
                        <p>Belum ada lowongan kerja yang diposting.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($lowongans->hasPages())
    <div class="p-4 border-t border-gray-100 bg-stone-50">
        {{ $lowongans->links() }}
    </div>
    @endif

</div>
@endsection