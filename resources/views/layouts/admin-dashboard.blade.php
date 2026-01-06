<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laku Dashboard')</title> @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <div class="flex h-screen">
        
        <aside class="w-64 bg-stone-900 text-white flex flex-col md:flex">
            <div class="h-20 flex items-center justify-center border-b border-stone-800">
                {{-- <i class="fas fa-seedling text-amber-500 text-2xl mr-2"></i> --}}
                <img class="h-12 group-hover:scale-110 transition duration-300 pr-2 "  src={{ asset('img/logolakuu.png') }} alt="logo">
                <h1 class="text-2xl font-bold tracking-wider">Laku<span class="text-amber-500">.</span></h1>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ url('/dashboard') }}" class="flex items-center px-4 py-3 text-stone-400 hover:bg-stone-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-home w-6"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 text-stone-400 hover:bg-stone-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-user-friends w-6"></i>
                    <span>Data Pengguna</span>
                </a>
                <a href="{{ route('admin.employer') }}" class="flex items-center px-4 py-3 text-stone-400 hover:bg-stone-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-briefcase w-6"></i>
                    <span>Data Employer</span>
                </a>
                <a href="{{ route('admin.lowongan') }}" class="flex items-center px-4 py-3 text-stone-400 hover:bg-stone-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-clipboard-list w-6"></i>
                    <span>Data Lowongan</span>
                </a>
            </nav>

            <div class="p-4 border-t border-stone-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center text-stone-400 hover:text-red-400 transition-colors px-4 w-full text-left">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden">
            
            <header class="flex justify-between items-center py-5 px-8 bg-white border-b border-gray-100 shadow-sm">
                <div class="flex items-center">
                    <h2 class="text-xl font-bold text-stone-800">@yield('page-title', 'Overview')</h2>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-bold text-stone-800">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-stone-500">{{ Auth::user()->email }}</div>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-amber-100 border border-amber-300 flex items-center justify-center text-amber-700">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
                @yield('content')  </div>

        </main>
    </div>

</body>
</html>