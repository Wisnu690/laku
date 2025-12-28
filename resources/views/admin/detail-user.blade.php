@extends('layouts.admin-dashboard')

@section('content')
<div class="max-w-4xl mx-auto">
    @if($user->role === 'employer')
        {{-- Jika yang dilihat adalah Employer --}}
        <a href="{{ route('admin.employer') }}" class="inline-flex items-center text-stone-500 hover:text-stone-800 mb-6 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Employer
        </a>
    @else
        {{-- Jika yang dilihat adalah User Biasa --}}
        <a href="{{ route('admin.users') }}" class="inline-flex items-center text-stone-500 hover:text-stone-800 mb-6 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar User
        </a>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-stone-50">
            <h3 class="text-lg font-bold text-stone-800">Detail Pengguna</h3>
        </div>

        <div class="p-8">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                
                <div class="flex-shrink-0">
                    <div class="w-32 h-32 rounded-full bg-stone-200 flex items-center justify-center text-stone-400 text-5xl border-4 border-white shadow-lg">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="flex-grow grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                    
                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Nama Lengkap</label>
                        <p class="text-lg font-semibold text-stone-800">{{ $user->name }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Email</label>
                        <p class="text-lg font-medium text-stone-600">{{ $user->email }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Role Akun</label>
                        <span class="inline-block px-3 py-1 bg-stone-100 text-stone-600 rounded-full text-sm font-semibold">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Bergabung Sejak</label>
                        <p class="text-stone-600">{{ $user->created_at->format('d F Y, H:i') }} WIB</p>
                    </div>

                </div>
            </div>
            
            <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end">
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2 bg-red-50 text-red-600 font-semibold rounded-lg hover:bg-red-100 transition">
                        <i class="fas fa-trash mr-2"></i> Hapus Akun Ini
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection