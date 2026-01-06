@extends('layouts.employer-dashboard')

@section('title', 'Data Lowongan - Laku')
@section('page-title', 'Kelola Data Lowongan')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-stone-50">
        <div>
            <h3 class="text-lg font-bold text-stone-800">Daftar Lowongan Saya</h3>
            <p class="text-sm text-stone-500">Total: {{ $jobs->count() }} Lowongan</p>
        </div>
        <a href="{{ route('joblists.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-semibold transition shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Baru
        </a>
    </div>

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
                @forelse($jobs as $job)
                <tr class="hover:bg-stone-50 transition">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/' . $job->image) }}" alt="Logo" class="w-10 h-10 rounded object-cover border">
                            <div>
                                <div class="font-bold text-stone-800">{{ $job->title }}</div>
                                <div class="text-xs text-stone-500">{{ $job->company }} • {{ $job->location }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="p-4">
                        <div class="font-medium">{{ $job->category }}</div>
                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-stone-200 text-stone-600 mt-1">
                            {{ $job->type }}
                        </span>
                    </td>

                    <td class="p-4 font-mono text-stone-600">
                        Rp {{ $job->salary }}
                    </td>

                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold 
                            {{ $job->status == 'Open' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $job->status }}
                        </span>
                    </td>

                    <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('job.applicants', $job->id) }}" class="p-2 bg-indigo-50 text-indigo-600 ...">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('joblists.edit', $job->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded hover:bg-blue-100 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('joblists.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Yakin hapus lowongan ini?');">
                                    @csrf
                                    @method('DELETE') <button type="submit" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-100 transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-stone-400">
                        <div class="mb-2"><i class="fas fa-folder-open text-4xl"></i></div>
                        <p>Belum ada lowongan yang dipasang.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection