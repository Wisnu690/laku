<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.navbar-user')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-gray-500 hover:text-yellow-600 mb-6 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
    
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        
                        <div class="relative"> @if($job->image)
                                <img src="{{ asset('storage/' . $job->image) }}" class="w-full h-auto">
                            @else
                                <div class="w-full h-64 flex items-center justify-center text-gray-400 bg-gray-200">
                                    <span class="text-lg">No Header Image</span>
                                </div>
                            @endif
                            
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-sm font-bold text-yellow-700 shadow-sm">
                                {{ $job->type }}
                            </div>
                        </div>
    
                        <div class="p-8">

                            <h3 class="text-lg font-bold text-gray-900 mb-4">Deskripsi Pekerjaan</h3>
                            <div class="prose max-w-none text-gray-600 leading-relaxed">
                                <p class="whitespace-pre-line">{{ $job->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-28">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Ringkasan</h3>
                        
                        <div class="space-y-4 mb-8">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Lowongan</p>
                                <p class="text-gray-900 font-medium">{{ $job->title }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Perusahaan</p>
                                <p class="text-gray-900 font-medium">{{ $job->company }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Lokasi</p>
                                <p class="text-gray-900 font-medium">{{ $job->location }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Gaji Ditawarkan</p>
                                <p class="text-gray-900 font-medium">IDR {{ number_format($job->salary) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Tipe Pekerjaan</p>
                                <p class="text-gray-900 font-medium">{{ $job->type }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">Tanggal Posting</p>
                                <p class="text-gray-900 font-medium">{{ $job->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
    
                        <div class="mt-6">
                            @auth
                                <form action="{{ route('loker.apply', $job->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition duration-200 transform hover:scale-105"
                                        onclick="return confirm('Yakin ingin melamar posisi ini menggunakan CV di profilmu?')">
                                        🚀 Lamar Sekarang
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block text-center w-full bg-gray-300 text-gray-700 font-bold py-3 px-4 rounded-lg cursor-not-allowed">
                                    🔒 Login untuk Melamar
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer-user')
    
</body>
</html>