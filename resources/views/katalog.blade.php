<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog</title>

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

    <!-- ================= HALAMAN KATALOG EVENT ================= -->
<div class="pt-24 px-8">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">
            Katalog Event 🎉
        </h1>
        <p class="text-slate-500">
            Temukan berbagai event menarik di Amikom
        </p>
    </div>

    <!-- Search -->
    <div class="mb-6 flex justify-between items-center flex-wrap gap-4">
        <input type="text"
            class="w-full md:w-1/3 px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500"
            placeholder="Cari event...">

        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Search
        </button>
    </div>

    <!-- Grid Event -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?seminar" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Seminar Teknologi AI
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    20 Mei 2025 • Auditorium
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Pelajari perkembangan AI terbaru bersama pakar industri.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?workshop" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Workshop Web Development
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    25 Mei 2025 • Lab Komputer
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Belajar membuat website dari dasar hingga mahir.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?music" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Festival Musik Kampus
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    30 Mei 2025 • Lapangan
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Nikmati pertunjukan musik dari berbagai band kampus.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?business" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Seminar Kewirausahaan
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    5 Juni 2025 • Aula
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Tips sukses membangun bisnis dari nol.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?coding" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Coding Bootcamp
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    10 Juni 2025 • Lab Programming
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Bootcamp intensif untuk menjadi developer profesional.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Event -->
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="https://source.unsplash.com/400x200/?startup" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">
                    Startup Talk
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    15 Juni 2025 • Auditorium
                </p>
                <p class="text-slate-600 text-sm mt-2">
                    Diskusi bersama founder startup sukses.
                </p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    Lihat Detail
                </button>
            </div>
        </div>

    </div>

</div>
</body>

</html>
