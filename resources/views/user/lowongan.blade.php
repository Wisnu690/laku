<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Lowongan Kerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-gray-50">

    @include('layouts.navbar-user')

    <main class="flex-grow pt-24">
        
        <section class="pb-12 bg-gray-50" id="loker">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                {{-- === HEADER & SEARCH BAR BARU === --}}
                <div class="flex flex-col items-center text-center mb-12">
                    <h2 class="font-bold text-[#b58b1f] text-3xl mb-3">Temukan Peluang Karier Setiap Hari</h2>
                    <h3 class="text-lg font-light italic text-gray-500 mb-8 max-w-2xl">
                        Kami hadir untuk memudahkan kamu mencari pekerjaan tanpa ribet dan tanpa buang waktu.
                    </h3>
                     
                    {{-- FORM PENCARIAN --}}
                    <form action="{{ route('user.lowongan') }}" method="GET" class="w-full max-w-4xl">
                        <div class="bg-white rounded-full px-6 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.08)] flex flex-col sm:flex-row items-center gap-4 border border-gray-100">

                            {{-- Dropdown Kategori --}}
                            <div class="w-full sm:w-auto flex-1 border-b sm:border-b-0 sm:border-r border-gray-200 sm:pr-4">
                            <select name="category" class="w-full bg-transparent outline-none text-gray-700 cursor-pointer py-2">
                                <option value="">Semua Kategori</option>
                                <option value="IT & Perangkat Lunak" {{ request('category') == 'IT & Perangkat Lunak' ? 'selected' : '' }}>IT & Perangkat Lunak</option>
                                <option value="Desain & Kreatif" {{ request('category') == 'Desain & Kreatif' ? 'selected' : '' }}>Desain & Kreatif</option>
                                <option value="Pemasaran" {{ request('category') == 'Pemasaran' ? 'selected' : '' }}>Pemasaran</option>
                                <option value="Penjualan" {{ request('category') == 'Penjualan' ? 'selected' : '' }}>Penjualan</option>
                                <option value="Keuangan & Akuntansi" {{ request('category') == 'Keuangan & Akuntansi' ? 'selected' : '' }}>Keuangan & Akuntansi</option>
                                <option value="Administrasi" {{ request('category') == 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                                <option value="Layanan Pelanggan" {{ request('category') == 'Layanan Pelanggan' ? 'selected' : '' }}>Layanan Pelanggan</option>
                                <option value="Perhotelan" {{ request('category') == 'Perhotelan' ? 'selected' : '' }}>Perhotelan</option>
                                <option value="Pendidikan" {{ request('category') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Teknik" {{ request('category') == 'Teknik' ? 'selected' : '' }}>Teknik</option>
                                <option value="Kesehatan" {{ request('category') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Lainnya" {{ request('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="w-full sm:w-auto flex-1 border-b sm:border-b-0 sm:border-r border-gray-200 sm:pr-4">
                            <select name="type" class="w-full bg-transparent outline-none text-gray-700 cursor-pointer py-2">
                                <option value="">Semua Tipe</option>

                                {{-- Value harus SAMA PERSIS dengan Database --}}
                                
                                <option value="Full-time" {{ request('type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                
                                <option value="Part-time" {{ request('type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                                
                                <option value="Kontrak" {{ request('type') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                
                                <option value="Freelance" {{ request('type') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                                
                                <option value="Magang" {{ request('type') == 'Magang' ? 'selected' : '' }}>Magang</option>
                            
                            </select>
                        </div>

                            {{-- Dropdown Lokasi Bali --}}
                            <div class="w-full sm:w-auto flex-1 sm:pl-4">
                                <select name="location" class="w-full bg-transparent outline-none text-gray-700 cursor-pointer py-2">
                                    <option value="" selected>Semua Lokasi</option>
                                    <option value="Badung" {{ request('location') == 'Badung' ? 'selected' : '' }}>Badung</option>
                                    <option value="Denpasar" {{ request('location') == 'Denpasar' ? 'selected' : '' }}>Denpasar</option>
                                    <option value="Gianyar" {{ request('location') == 'Gianyar' ? 'selected' : '' }}>Gianyar</option>
                                    <option value="Tabanan" {{ request('location') == 'Tabanan' ? 'selected' : '' }}>Tabanan</option>
                                    <option value="Bangli" {{ request('location') == 'Bangli' ? 'selected' : '' }}>Bangli</option>
                                    <option value="Karangasem" {{ request('location') == 'Karangasem' ? 'selected' : '' }}>Karangasem</option>
                                    <option value="Klungkung" {{ request('location') == 'Klungkung' ? 'selected' : '' }}>Klungkung</option>
                                    <option value="Buleleng" {{ request('location') == 'Buleleng' ? 'selected' : '' }}>Buleleng</option>
                                    <option value="Jembrana" {{ request('location') == 'Jembrana' ? 'selected' : '' }}>Jembrana</option>
                                </select>
                            </div>

                            {{-- Tombol Cari --}}
                            <button type="submit" class="w-full sm:w-auto bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-8 py-3 rounded-full transition-all shadow-md">
                                Cari Kerja
                            </button>
                        </div>
                    </form>
                </div>
                {{-- === END HEADER === --}}

                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-l-4 border-yellow-500 pl-4">
                    Hasil Pencarian
                </h2>
    
                {{-- GRID LOWONGAN --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($jobs as $job)
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col h-full">
                            
                            {{-- Gambar Loker --}}
                            <div class="h-48 bg-gray-200 relative overflow-hidden">
                                @if($job->image)
                                    <img src="{{ asset('storage/' . $job->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <span class="text-sm">No Image</span>
                                    </div>
                                @endif
                                <span class="absolute top-3 right-3 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-gray-700 shadow-sm">
                                    {{ $job->type }}
                                </span>
                            </div>
    
                            {{-- Konten --}}
                            <div class="p-5 flex flex-col flex-grow">
                                <h4 class="font-bold text-lg text-gray-900 mb-1 line-clamp-1 hover:text-yellow-600 transition-colors">
                                    {{ $job->title }}
                                </h4>
                                <p class="text-sm text-gray-500 mb-2">{{ $job->company ?? 'Perusahaan' }}</p>
                                
                                @if($job->category)
                                    <span class="inline-block bg-yellow-50 text-yellow-600 text-[10px] px-2 py-0.5 rounded-full font-medium mb-3">
                                        {{ $job->category }}
                                    </span>
                                @endif

                                {{-- Info Bawah --}}
                                <div class="mt-auto pt-4 border-t border-gray-100">
                                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ Str::limit($job->location, 10) }}
                                        </span>
                                    </div>
                                    <a href="{{ route('job.show', $job->id) }}" class="block w-full text-center py-2 bg-yellow-50 text-yellow-700 rounded-lg font-medium hover:bg-yellow-100 transition-colors text-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <div class="bg-gray-50 p-8 rounded-xl border border-dashed border-gray-300 max-w-lg mx-auto">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-gray-500 font-medium">
                                    Maaf, tidak ada lowongan yang cocok dengan filter kamu.
                                </p>
                                <a href="{{ route('user.lowongan') }}" class="text-yellow-600 text-sm hover:underline mt-2 inline-block">Reset Filter</a>
                            </div>
                        </div>
                    @endforelse
                </div>
    
                {{-- PAGINATION --}}
                <div class="mt-10 flex justify-center bg-white p-4 rounded-lg">
                    {{ $jobs->withQueryString()->links() }}
                </div>
            </div>
        </section>
    
    </main>

    @include('layouts.footer-user')
    
</body>
</html>