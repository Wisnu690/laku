@extends('layouts.employer-dashboard')

@section('title', 'Dashboard Employer - Laku')
@section('page-title', 'Dashboard Employer')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-stone-500 mb-1">Total Lowongan</p>
                <h3 class="text-3xl font-bold text-stone-800">{{ $totalLowongan }}</h3>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                <i class="fas fa-briefcase text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-stone-500 mb-1">Lowongan Tayang (Open)</p>
                <h3 class="text-3xl font-bold text-green-600">{{ $lowonganAktif }}</h3>
            </div>
            <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-stone-500 mb-1">Lowongan Ditutup</p>
                <h3 class="text-3xl font-bold text-red-600">{{ $lowonganTutup }}</h3>
            </div>
            <div class="p-3 bg-red-50 text-red-600 rounded-lg">
                <i class="fas fa-times-circle text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r shadow-sm">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-blue-500"></i>
        </div>
        <div class="ml-3">
            <p class="text-sm text-blue-700">
                Selamat datang di Dashboard Perusahaan! Gunakan menu di samping untuk mengelola lowongan pekerjaan Anda.
            </p>
        </div>
    </div>
</div>


@endsection