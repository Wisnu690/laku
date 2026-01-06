<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-gray-50">

    @include('layouts.navbar-user')

    <div class="py-12 pt-24 flex-grow">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Riwayat Lamaran</h2>
    <p class="text-gray-500 mt-1">Pantau terus status lamaran kerja yang sudah kamu ajukan.</p>
</div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg min-h-[70vh] flex flex-col">
                
                <div class="p-6 text-gray-900">
                    
                    @if($applications->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-gray-500">Kamu belum pernah melamar pekerjaan apapun.</p>
                            <a href="/" class="text-blue-600 hover:underline mt-2 inline-block">Cari Loker Dulu Yuk!</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                                        <th class="py-3 px-4 border-b">Pekerjaan</th>
                                        <th class="py-3 px-4 border-b">Tanggal Melamar</th>
                                        <th class="py-3 px-4 border-b text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $apply)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 border-b">
                                            <div class="font-bold text-lg">
                                                {{ $apply->job->title ?? 'Lowongan Dihapus' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $apply->job->perusahaan ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 border-b">
                                            {{ $apply->created_at->format('d M Y') }}
                                        </td>
                                        <td class="py-3 px-4 border-b text-center">
                                            @if($apply->status == 'pending')
                                                <span class="bg-yellow-100 text-yellow-600 text-xs font-semibold px-2.5 py-0.5 rounded">Menunggu</span>
                                            @elseif($apply->status == 'interview')
                                                <span class="bg-yellow-200 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">Interview</span>
                                            @elseif($apply->status == 'accepted')
                                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Diterima</span>
                                            @elseif($apply->status == 'rejected')
                                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer-user')
    
</body>
</html>