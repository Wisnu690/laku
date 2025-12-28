@extends('layouts.admin-dashboard')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mb-8">
    <h2 class="text-3xl font-bold text-stone-800">Halo, {{ Auth::user()->name ?? 'Admin' }} 👋</h2>
    <p class="text-stone-500 mt-1">Berikut statistik Data Laku hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-400 flex justify-between items-center">
        <div>
            <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">TOTAL PELAMAR</p>
            <h3 class="text-4xl font-bold text-stone-800 mt-2">{{ $totalPelamar }}</h3>
            <p class="text-xs text-stone-400 mt-2">Akun pencari kerja aktif</p>
        </div>
        <div class="p-4 bg-yellow-50 rounded-lg text-yellow-500">
            <i class="fas fa-users text-3xl"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-400 flex justify-between items-center">
        <div>
            <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">TOTAL COMPANY</p>
            <h3 class="text-4xl font-bold text-stone-800 mt-2">{{ $totalCompany }}</h3>
            <p class="text-xs text-stone-400 mt-2">Perusahaan terdaftar</p>
        </div>
        <div class="p-4 bg-gray-100 rounded-lg text-stone-600">
            <i class="fas fa-building text-3xl"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-400 flex justify-between items-center">
        <div>
            <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">TOTAL LOWONGAN</p>
            <h3 class="text-4xl font-bold text-stone-800 mt-2">{{ $totalLowongan }}</h3>
            <p class="text-xs text-stone-400 mt-2">Posisi siap dilamar</p>
        </div>
        <div class="p-4 bg-yellow-100 rounded-lg text-yellow-600">
            <i class="fas fa-briefcase text-3xl"></i>
        </div>
    </div>

</div>
@endsection