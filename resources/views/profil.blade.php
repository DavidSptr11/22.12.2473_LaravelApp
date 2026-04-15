<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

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

    <!-- ================= HALAMAN PROFIL ================= -->
<div class="pt-24 px-8 flex justify-center">

    <div class="bg-white shadow-lg rounded-xl border border-slate-200 max-w-2xl w-full">

        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-32 rounded-t-xl"></div>

        <!-- Profile Content -->
        <div class="px-6 pb-6 -mt-16 text-center">

            <!-- Foto Profil -->
            <img src="https://i.pravatar.cc/150?img=3"
                class="w-32 h-32 rounded-full border-4 border-white mx-auto shadow-md">

            <!-- Nama -->
            <h2 class="text-2xl font-bold text-slate-800 mt-4">
                I Made David Adhi Saputra
            </h2>

            <!-- Role -->
            <p class="text-slate-500">
                Mahasiswa Sistem Informasi
            </p>

            <!-- Info -->
            <div class="mt-6 text-left space-y-4">

                <div>
                    <p class="text-sm text-slate-500">Email</p>
                    <p class="text-slate-800 font-medium">david.saputra@students.amikom.ac.id</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">NIM</p>
                    <p class="text-slate-800 font-medium">22.12.2473</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Program Studi</p>
                    <p class="text-slate-800 font-medium">Sistem Informasi</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Universitas</p>
                    <p class="text-slate-800 font-medium">Universitas Amikom</p>
                </div>

            </div>

            <!-- Button -->
            <button
                class="mt-6 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition shadow">
                Edit Profil
            </button>

        </div>

    </div>

</div>

</body>

</html>
