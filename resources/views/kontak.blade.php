<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Kontak</title>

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

    <!-- ================= CONTENT ================= -->
    <div class="pt-24 flex items-center justify-center min-h-screen px-4">

        <div class="bg-white p-8 rounded-xl shadow-lg border border-slate-200 text-center max-w-sm w-full">

            <h1 class="text-2xl font-bold text-slate-800 mb-2">
                Hubungi Kami
            </h1>

            <p class="text-slate-500 mb-6">
                Email: admin@amikomeventhub.com
            </p>

            <a href="/"
                class="inline-block bg-indigo-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-indigo-700 hover:shadow-md transition duration-300">
                Kembali ke Home
            </a>

        </div>

    </div>

</body>

</html>
