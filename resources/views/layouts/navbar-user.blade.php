<header class="z-50 fixed w-full bg-[#6e5827]/70 backdrop-blur-md">
    <div class="mx-10">
        <div class="relative flex items-center justify-between py-4 text-white">

            <!-- LOGO -->
            <a class="group flex items-center text-2xl font-black" href="#">
                <span class="mr-2">
                    <img class="h-12 group-hover:scale-110 transition duration-300" src={{ asset('img/logolakuu.png') }} alt="logo">
                </span>
                <span class="group-hover:text-[#b58b1f] duration-300">Laku - Find our jobs</span>
            </a>

            <!-- MOBILE MENU BUTTON -->
            <input class="peer hidden" type="checkbox" id="navbar-open" />
            <label class="absolute right-0 cursor-pointer text-2xl hover:text-[#b58b1f] sm:hidden" for="navbar-open">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.4em" viewBox="0 0 448 512">
                    <path fill="currentColor"
                        d="M0 96c0-17.7 14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zm0 160c0-17.7 14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zm416 192H32c-17.7 0-32-14.3-32-32s14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32z" />
                </svg>
            </label>

            <!-- NAVIGATION (CENTER MENU) -->
            <nav class="hidden sm:flex absolute left-1/2 -translate-x-1/2">
                <ul class="flex gap-x-10 text-white font-medium">
                    <li><a href="{{ route('user.dashboard') }}" class="hover:text-[#b58b1f]">Beranda</a></li>
                    <li><a href="{{ route('user.lowongan') }}" class="hover:text-[#b58b1f]">Lowongan</a></li>
                    <li>
                        <a href="{{ route('lamaran.history') }}" class="hover:text-[#b58b1f]">
                            Riwayat Lamaran
                        </a>
                    </li>

                </ul>
            </nav>

           <!-- AUTH STATE -->
            <div class="hidden sm:flex items-center gap-x-4">

                @auth
                    <!-- PROFILE DROPDOWN -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center gap-2 hover:text-[#b58b1f]">
                            <span class="font-semibold">{{ Auth::user()->name }}</span>

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- DROPDOWN MENU -->
                        <div id="dropdownMenu"
                            class="absolute right-0 mt-2 bg-white text-black shadow-lg rounded-lg py-2 w-40 hidden">

                            <a href="/profile" class="block px-4 py-2 hover:bg-gray-100">
                                Profil
                            </a>

                            <form method="POST" action="/logout">
                                @csrf
                                <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    <!-- LOGIN & DAFTAR -->
                    <a href="/login" class="hover:text-[#b58b1f] font-semibold">Login</a>

                    <a href="/register"
                    class="px-5 py-2 bg-[#b58b1f] text-white font-semibold rounded-xl hover:bg-[#cfa632] transition">
                    Daftar
                    </a>
                @endauth

            </div>

        </div>
    </div>
    <script>
    const profileBtn = document.getElementById('profileBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');

    if (profileBtn) {
        profileBtn.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });
    }
</script>

</header>