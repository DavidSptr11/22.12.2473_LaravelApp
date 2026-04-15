<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<!-- ================= NAVBAR ================= -->
<nav class="w-full bg-white shadow-md fixed top-0 left-0 z-50">
    <div class="w-full px-8 py-3 flex items-center">

        <!-- Logo (Kiri - mentok kiri) -->
        <a href="#" class="font-semibold text-xl text-slate-800">
            LARAVEL APP
        </a>

        <!-- Kanan (Menu + Search - mentok kanan) -->
        <div class="hidden lg:flex items-center gap-6 ml-auto">

            <!-- Menu -->
            <ul class="flex items-center gap-6 text-lg text-slate-600">
                <li><a href="{{ url('/') }}" class="hover:text-slate-900">Home</a></li>
                <li><a href="{{ url('/profil') }}" class="hover:text-slate-900">Profil</a></li>
                <li><a href="{{ url('/katalog') }}" class="hover:text-slate-900">Katalog</a></li>
                <li><a href="{{ url('/bantuan') }}" class="hover:text-slate-900">Bantuan</a></li>
                <li><a href="{{ url('/kontak') }}" class="hover:text-slate-900">Kontak</a></li>
            </ul>

            <!-- Search -->
            <div class="flex items-center gap-2">
                <input type="text"
                    class="px-3 py-2 border border-slate-200 rounded-md text-base focus:outline-none focus:border-slate-400"
                    placeholder="Search...">
                <button class="bg-slate-800 text-white px-4 py-2 rounded-md text-base hover:bg-slate-700">
                    Search
                </button>
            </div>

        </div>

        <!-- Hamburger (Mobile) -->
        <button class="lg:hidden ml-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

    </div>
</nav>

<!-- ================= DASHBOARD AMIKOM EVENT HUB ================= -->
<div class="pt-24 px-8">

    <!-- HERO / WELCOME -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 rounded-xl shadow-lg mb-10">
        <h1 class="text-3xl font-bold mb-2">
            Amikom Event Hub 🎉
        </h1>
        <p class="text-lg">
            Platform informasi dan manajemen event kampus Amikom
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <div class="bg-white p-6 rounded-xl shadow border">
            <p class="text-slate-500 text-sm">Total Event</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">25</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <p class="text-slate-500 text-sm">Event Aktif</p>
            <h2 class="text-2xl font-bold text-green-600 mt-2">10</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <p class="text-slate-500 text-sm">Peserta Terdaftar</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">320</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <p class="text-slate-500 text-sm">Event Selesai</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">15</h2>
        </div>

    </div>

    <!-- EVENT TERBARU -->
    <div class="mb-10">
        <h2 class="text-xl font-semibold text-slate-800 mb-4">
            Event Terbaru
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Card Event -->
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <img src="https://source.unsplash.com/400x200/?event" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">
                        Seminar Teknologi AI
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        20 Mei 2025 • Auditorium
                    </p>
                    <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                        Lihat Detail
                    </button>
                </div>
            </div>

            <!-- Card Event -->
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <img src="https://source.unsplash.com/400x200/?conference" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">
                        Workshop Web Development
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        25 Mei 2025 • Lab Komputer
                    </p>
                    <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                        Lihat Detail
                    </button>
                </div>
            </div>

            <!-- Card Event -->
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <img src="https://source.unsplash.com/400x200/?music-event" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">
                        Festival Musik Kampus
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        30 Mei 2025 • Lapangan
                    </p>
                    <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                        Lihat Detail
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- INFO PLATFORM -->
    <div class="bg-white p-6 rounded-xl shadow border">
        <h2 class="text-lg font-semibold text-slate-800 mb-2">
            Tentang Amikom Event Hub
        </h2>
        <p class="text-slate-600">
            Amikom Event Hub adalah sistem informasi berbasis web yang digunakan untuk
            mengelola, mempublikasikan, dan mempermudah mahasiswa dalam menemukan
            berbagai event kampus seperti seminar, workshop, dan festival.
        </p>
    </div>

</div>

</body>

</html>
