@extends('layouts.admin-dashboard')

@section('content')

{{-- Container Utama (Style disamakan dengan Employer Dashboard) --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    {{-- Header Tabel --}}
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-stone-50">
        <div>
            <h3 class="text-lg font-bold text-stone-800">Daftar Pengguna (User)</h3>
            <p class="text-sm text-stone-500">Total: {{ $users->total() }} Akun Terdaftar</p>
        </div>
        {{-- Tombol Export/Print (Opsional, jika tidak ada bisa dihapus) --}}
        
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                {{-- Header Kolom (Style disamakan: Uppercase, Stone-100) --}}
                <tr class="bg-stone-100 text-stone-600 text-sm uppercase tracking-wider">
                    <th class="p-4 font-semibold border-b">Pengguna</th>
                    <th class="p-4 font-semibold border-b">Role</th>
                    <th class="p-4 font-semibold border-b">Bergabung Sejak</th>
                    <th class="p-4 font-semibold border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-stone-700">
                @forelse($users as $user)
                <tr class="hover:bg-stone-50 transition">
                    
                    {{-- Kolom 1: Avatar + Nama + Email --}}
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            {{-- Avatar Placeholder (Konsisten dengan gambar di Job) --}}
                            <div class="w-10 h-10 rounded-full bg-stone-200 flex items-center justify-center text-stone-500 border border-stone-300">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <div class="font-bold text-stone-800">{{ $user->name }}</div>
                                <div class="text-xs text-stone-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- Kolom 2: Role --}}
                    <td class="p-4">
                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-stone-200 text-stone-600 font-semibold">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    {{-- Kolom 3: Tanggal --}}
                    <td class="p-4 font-mono text-stone-600">
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    {{-- Kolom 4: Aksi (Style tombol disamakan) --}}
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Tombol Detail (Biru) --}}
                            <a href="{{ route('admin.users.show', $user->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded hover:bg-blue-100 transition" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Tombol Hapus (Merah) --}}
                            {{-- Pastikan route destroy user sudah dibuat jika ingin fungsi ini jalan --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $user->name }}?');">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-100 transition" title="Hapus User">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                {{-- Empty State (Style disamakan) --}}
                <tr>
                    <td colspan="4" class="p-8 text-center text-stone-400">
                        <div class="mb-2"><i class="fas fa-users-slash text-4xl"></i></div>
                        <p>Belum ada data pengguna yang ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination (Di footer box) --}}
    @if($users->hasPages())
    <div class="p-4 border-t border-gray-100 bg-stone-50">
        {{ $users->links() }}
    </div>
    @endif

</div>

@endsection