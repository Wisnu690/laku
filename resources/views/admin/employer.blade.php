@extends('layouts.admin-dashboard')

@section('content')

{{-- Container Utama --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    {{-- Header Tabel --}}
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-stone-50">
        <div>
            <h3 class="text-lg font-bold text-stone-800">Daftar Employer</h3>
            <p class="text-sm text-stone-500">Total: {{ $employers->total() }} Akun Employer</p>
        </div>
        
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-100 text-stone-600 text-sm uppercase tracking-wider">
                    <th class="p-4 font-semibold border-b">Nama Employer</th>
                    <th class="p-4 font-semibold border-b">Email Akun</th>
                    <th class="p-4 font-semibold border-b">Bergabung Sejak</th>
                    <th class="p-4 font-semibold border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-stone-700">
                @forelse($employers as $employer)
                <tr class="hover:bg-stone-50 transition">
                    
                    {{-- Kolom 1: Nama Employer --}}
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            {{-- Icon Building/Briefcase untuk Employer --}}
                            <div class="w-10 h-10 rounded bg-amber-50 flex items-center justify-center text-amber-600 border border-amber-100">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div>
                                <div class="font-bold text-stone-800">{{ $employer->name }}</div>
                                <div class="text-xs text-stone-500">ID: #{{ $employer->id }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- Kolom 2: Email --}}
                    <td class="p-4">
                        <div class="text-stone-600">{{ $employer->email }}</div>
                    </td>

                    {{-- Kolom 3: Tanggal --}}
                    <td class="p-4 font-mono text-stone-600">
                        {{ $employer->created_at->format('d M Y') }}
                    </td>

                    {{-- Kolom 4: Aksi --}}
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Route detail (menggunakan ID user) --}}
                            <a href="{{ route('admin.users.show', $employer->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded hover:bg-blue-100 transition" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Route hapus (menggunakan ID user) --}}
                            <form action="{{ route('admin.users.destroy', $employer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus employer {{ $employer->name }}? Lowongan yang dipasang juga akan terhapus.');">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-100 transition" title="Hapus Akun">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-stone-400">
                        <div class="mb-2"><i class="fas fa-briefcase text-4xl opacity-50"></i></div>
                        <p>Belum ada employer yang terdaftar.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($employers->hasPages())
    <div class="p-4 border-t border-gray-100 bg-stone-50">
        {{ $employers->links() }}
    </div>
    @endif

</div>
@endsection