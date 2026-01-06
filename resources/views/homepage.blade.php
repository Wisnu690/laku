<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laku - Homepage</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.navbar')
    @include('layouts.hero')
    <section class="py-16 bg-gray-50 border-t border-gray-200 scroll-mt-9" id="loker">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- JUDUL SECTION --}}
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Lowongan Terbaru</h2>
                <p class="mt-2 text-gray-500">Temukan kesempatan karir yang cocok untukmu hari ini.</p>
            </div>

            {{-- GRID LOWONGAN --}}
            <div   class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 scroll-mt-8">
                @forelse($jobs as $job)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col h-full">
                        
                        {{-- Gambar Loker --}}
                        <div class="h-48 bg-gray-200 relative overflow-hidden ">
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
                            <p class="text-sm text-gray-500 mb-4">{{ $job->company ?? 'Perusahaan' }}</p>
                            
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
                        <p class="text-gray-500">Belum ada lowongan tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if ($jobs->hasPages())
                <div class="mt-10 flex justify-center bg-white p-4 rounded-lg">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>
    </section>
    <section class="py-24 relative xl:mr-0 lg:mr-5 mr-0" id="about">
            <div class="w-full max-w-7xl px-4 md:px-5 lg:px-5 mx-auto">
                <div class="w-full justify-start items-center xl:gap-12 gap-10 grid lg:grid-cols-2 grid-cols-1">
                    <div class="w-full flex-col justify-center lg:items-start items-center gap-10 inline-flex">
                        <div class="w-full flex-col justify-center items-start gap-8 flex">
                            <div class="flex-col justify-start lg:items-start items-center gap-4 flex">
                                <h6 class="text-gray-400 text-base font-normal leading-relaxed">Tentang Kami</h6>
                                <div class="w-full flex-col justify-start lg:items-start items-center gap-3 flex">
                                    <h2 class="text-yellow-700 text-4xl font-bold font-manrope leading-normal lg:text-start text-center">
                                        Membuka Peluang Kerja Tanpa Batas</h2>
                                    <p class="text-gray-500 text-base font-normal leading-relaxed lg:text-start text-center">
                                        Laku hadir sebagai jembatan antara talenta hebat dan perusahaan terbaik. Kami percaya bahwa
                                        kesempatan kerja seharusnya mudah ditemukan, cepat dilamar, dan sepenuhnya gratis bagi pencari kerja.</p>
                                </div>
                            </div>
                            <div class="w-full flex-col justify-center items-start gap-6 flex">
                                <div class="w-full justify-start items-center gap-8 grid md:grid-cols-2 grid-cols-1">
                                    
                                    <div class="w-full h-full p-3.5 rounded-xl border border-gray-200 hover:border-gray-400 transition-all duration-700 ease-in-out flex-col justify-start items-start gap-2.5 inline-flex">
                                        <h4 class="text-gray-900 text-2xl font-bold font-manrope leading-9">1+ Tahun</h4>
                                        <p class="text-gray-500 text-base font-normal leading-relaxed">Mendukung Perjalanan Karier Anak Bangsa</p>
                                    </div>

                                    <div class="w-full h-full p-3.5 rounded-xl border border-gray-200 hover:border-gray-400 transition-all duration-700 ease-in-out flex-col justify-start items-start gap-2.5 inline-flex">
                                        <h4 class="text-gray-900 text-2xl font-bold font-manrope leading-9">
                                            {{ number_format($countPelamar) }} Kandidat
                                        </h4>
                                        <p class="text-gray-500 text-base font-normal leading-relaxed">Telah Bergabung Siap Kerja</p>
                                    </div>
                                </div>

                                <div class="w-full h-full justify-start items-center gap-8 grid md:grid-cols-2 grid-cols-1">
                                    
                                    <div class="w-full p-3.5 rounded-xl border border-gray-200 hover:border-gray-400 transition-all duration-700 ease-in-out flex-col justify-start items-start gap-2.5 inline-flex">
                                        <h4 class="text-gray-900 text-2xl font-bold font-manrope leading-9">
                                            {{ number_format($countEmployer) }} Perusahaan
                                        </h4>
                                        <p class="text-gray-500 text-base font-normal leading-relaxed">Mempercayai Platform Kami</p>
                                    </div>

                                    <div class="w-full h-full p-3.5 rounded-xl border border-gray-200 hover:border-gray-400 transition-all duration-700 ease-in-out flex-col justify-start items-start gap-2.5 inline-flex">
                                        <h4 class="text-gray-900 text-2xl font-bold font-manrope leading-9">
                                            {{ number_format($countJobs) }} Lowongan
                                        </h4>
                                        <p class="text-gray-500 text-base font-normal leading-relaxed">Tersedia Untuk Dilamar Hari Ini</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:justify-start justify-center items-start flex">
                        <div class="sm:w-[564px] w-full sm:h-[646px] h-full sm:bg-gray-100 rounded-3xl sm:border border-gray-200 relative">
                            <img class="sm:mt-5 sm:ml-5 w-full h-full rounded-3xl object-cover" src="https://pagedone.io/asset/uploads/1717742431.png" alt="about Us image" />
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <div id="contact">
        @include('layouts.contact')
    </div>
    @include('layouts.footer')
    
</body>
</html>