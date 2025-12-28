    <div class="flex  flex-col items-center text-center mt-10">
            <h2 class="font-bold text-[#b58b1f] text-2xl mb-2">Temukan Peluang Karier Setiap Hari </h2>
            <h3 class="text-xl font-light italic mb-5 mx-4">Kami hadir untuk memudahkan kamu mencari pekerjaan tanpa ribet dan tanpa buang waktu.</h3>
             
<div class="w-full max-w-5xl mx-auto bg-white rounded-full px-8 py-4 
            shadow-[0_4px_20px_rgba(0,0,0,0.12)] flex items-center gap-4 ">

    <!-- Dropdown Kategori -->
    <select class="bg-transparent outline-none border-r pr-32">
        <option disabled selected>Pilih Kategori</option>
        <option>IT & Software</option>
        <option>Design</option>
        <option>Marketing</option>
    </select>

    <!-- Dropdown Lokasi Bali -->
    <select class="bg-transparent outline-none flex-1">
        <option disabled selected>Pilih Lokasi</option>
        <option>Badung</option>
        <option>Denpasar</option>
        <option>Gianyar</option>
        <option>Tabanan</option>
        <option>Bangli</option>
        <option>Karangasem</option>
        <option>Klungkung</option>
        <option>Buleleng</option>
        <option>Jembrana</option>
    </select>

    <!-- Tombol -->
    <button class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-8 py-2 rounded-full">
        Cari Kerja
    </button>
</div>

    </div>

    <div class="max-w-6xl mx-auto py-12 px-4">

        <h2 class="text-3xl font-bold mb-8 text-gray-800">
            Daftar Lowongan Kerja
        </h2>

        <!-- Grid Job List -->
        <div id="job-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
             + <!-- Jobs injected by JS -->
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-10">
            <button id="load-more"
                class="px-6 py-2 bg-yellow-600 text-white font-semibold rounded-lg shadow hover:bg-yellow-700 transition">
                Load More
            </button>
        </div>

    </div>