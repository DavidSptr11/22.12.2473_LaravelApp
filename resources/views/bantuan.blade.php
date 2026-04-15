<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan (FAQ)</title>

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

<!-- ================= HALAMAN BANTUAN ================= -->
<div class="pt-24 px-8">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">
            Pusat Bantuan ❓
        </h1>
        <p class="text-slate-500">
            Temukan jawaban atas pertanyaan seputar Amikom Event Hub
        </p>
    </div>

    <!-- FAQ -->
    <div class="space-y-4 mb-10">

        <!-- Item -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <h2 class="font-semibold text-slate-800">
                Bagaimana cara mendaftar event?
            </h2>
            <p class="text-slate-600 mt-2 text-sm">
                Pilih event di halaman katalog, lalu klik tombol "Lihat Detail" dan daftar melalui form yang tersedia.
            </p>
        </div>

        <!-- Item -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <h2 class="font-semibold text-slate-800">
                Apakah event berbayar?
            </h2>
            <p class="text-slate-600 mt-2 text-sm">
                Beberapa event gratis, namun ada juga yang berbayar. Informasi harga tersedia di detail event.
            </p>
        </div>

        <!-- Item -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <h2 class="font-semibold text-slate-800">
                Bagaimana cara mendapatkan tiket?
            </h2>
            <p class="text-slate-600 mt-2 text-sm">
                Setelah mendaftar, tiket akan dikirim melalui email atau bisa diakses di akun kamu.
            </p>
        </div>

        <!-- Item -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <h2 class="font-semibold text-slate-800">
                Apakah bisa membatalkan pendaftaran?
            </h2>
            <p class="text-slate-600 mt-2 text-sm">
                Ya, kamu bisa membatalkan melalui halaman profil sebelum batas waktu yang ditentukan.
            </p>
        </div>

    </div>

    <!-- Kontak Bantuan -->
    <div class="bg-white p-6 rounded-xl shadow border text-center">
        <h2 class="text-xl font-semibold text-slate-800 mb-2">
            Masih butuh bantuan?
        </h2>
        <p class="text-slate-500 mb-4">
            Hubungi tim kami melalui email berikut
        </p>

        <p class="text-indigo-600 font-semibold">
            admin@amikomeventhub.com
        </p>

        <a href="{{ url('/kontak') }}"
            class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
            Hubungi Kami
        </a>
    </div>

</div>

</body>

</html>
