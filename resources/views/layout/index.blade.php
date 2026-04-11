<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akademi Pustaka - @yield('title')</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<style>
    [x-cloak] { 
    display: none !important; 
}
</style>

<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#3d2b1f] text-white p-6 flex flex-col gap-8 fixed h-full z-20">
            <div class="flex items-center gap-3 p-4 bg-[#3d2b1f]">

                <div class="w-20 h-20 flex items-center justify-center flex-shrink-0">
                    <img src="/img/Logo.png" alt="Logo" class="w-full h-full object-contain">
                </div>

                <div class="flex flex-col justify-center">
                    <h1 class="text-[20px] font-black leading-[0.8] tracking-tight uppercase">
                        <span class="text-[#b91c1c]">Akademi</span><br>
                        <span class="text-[#b91c1c]">Pustaka</span>
                    </h1>
                </div>
            </div>

            @if (Auth::user()->role == 'Anggota')
                <nav class="flex flex-col gap-2">
                    <a href="/"
                        class="flex items-center gap-3 {{ Request::is('dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-house text-xl"></i> Dashboard
                    </a>
                    <a href="/daftar-buku"
                        class="flex items-center gap-3 {{ Request::is('daftar-buku') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-books text-xl"></i> Daftar Buku
                    </a>
                    <a href="/peminjaman"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i class="ph-bold ph-hand-pointing text-xl group-hover:rotate-12 transition-transform"></i>
                        Peminjaman Buku
                    </a>
                </nav>
            @elseif (Auth::user()->role == 'Petugas')
                <nav class="flex flex-col gap-2">
                    <a href="/"
                        class="flex items-center gap-3 {{ Request::is('dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-house text-xl"></i> Dashboard
                    </a>
                    <a href="/pengajuan-pinjam"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i class="ph-bold ph-hand-pointing text-xl group-hover:rotate-12 transition-transform"></i>
                        Pengajuan Pinjam
                    </a>
                    <a href="/pengembalian-buku"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i
                            class="ph-bold ph-arrow-counter-clockwise text-xl group-hover:-rotate-12 transition-transform"></i>
                        pengembalian Buku
                    </a>
                    <a href="/denda-buku"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i
                            class="ph-bold ph-arrow-counter-clockwise text-xl group-hover:-rotate-12 transition-transform"></i>
                        Denda Buku
                    </a>
                    <a href="/buku"
                        class="flex items-center gap-3 {{ Request::is('buku*') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-books text-xl"></i> Buku
                    </a>
                    <a href="/riwayat"
                        class="flex items-center gap-3 {{ Request::is('riwayat') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-books text-xl"></i> Riwayat
                    </a>
                </nav>
            @elseif (Auth::user()->role == 'KepalaPerpus')
                <nav class="flex flex-col gap-2">
                    <a href="/"
                        class="flex items-center gap-3 {{ Request::is('dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-house text-xl"></i> Dashboard
                    </a>
                    <a href="/daftar-buku"
                        class="flex items-center gap-3 {{ Request::is('buku*') ? 'bg-white/20' : 'hover:bg-white/10' }} py-3 px-4 rounded-full transition">
                        <i class="ph-bold ph-books text-xl"></i> Daftar Buku
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i class="ph-bold ph-hand-pointing text-xl group-hover:rotate-12 transition-transform"></i>
                        Pinjam Buku
                    </a>
                    <a href="/pengguna"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i
                            class="ph-bold ph-arrow-counter-clockwise text-xl group-hover:-rotate-12 transition-transform"></i>
                        Daftar-Pengguna
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 py-3 px-4 hover:bg-white/10 rounded-full transition group">
                        <i
                            class="ph-bold ph-arrow-counter-clockwise text-xl group-hover:-rotate-12 transition-transform"></i>
                        Kembalikan
                    </a>
                </nav>
            @endif
        </aside>

        <div class="flex-1 ml-64">
            <!-- Header -->
            <header class="flex justify-between items-center p-8 sticky top-0 bg-gray-100/80 backdrop-blur-md z-10">
                <h2 class="text-2xl font-bold text-red-700">@yield('page_title')</h2>

                <div class="flex items-center gap-6">
                    <button class="relative hover:bg-gray-200 p-2 rounded-full transition">
                        <i class="ph-bold ph-bell text-2xl text-gray-700"></i>
                        <span
                            class="absolute top-1 right-1 bg-red-500 text-white text-[10px] px-1.5 rounded-full border-2 border-gray-100">7</span>
                    </button>

                    <!-- Profile Dropdown Container -->
                    <div class="relative group">
                        <div
                            class="flex items-center gap-3 border border-gray-300 rounded-2xl p-2 bg-white shadow-sm pr-6 cursor-pointer group-hover:border-orange-400 transition-all">
                            <div class="relative">
                                <img src="{{ Auth::user()->profile_photo
                                    ? asset('storage/' . Auth::user()->profile_photo)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->username) . '&background=random' }}"
                                    class="w-10 h-10 rounded-full border-2 border-gray-100 object-cover" alt="Profile">
                                <div
                                    class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full">
                                </div>
                            </div>
                            <div class="text-sm">
                                <p class="font-bold text-gray-800 leading-none mb-1 text-[13px]">
                                    {{ Auth::user()->username }}</p>
                                <p class="text-gray-500 text-[11px]">{{ Auth::user()->email }}</p>
                            </div>
                            <i
                                class="ph-bold ph-caret-down text-[10px] ml-2 text-gray-400 group-hover:rotate-180 transition-transform"></i>
                        </div>

                        <!-- Dropdown Menu -->
                        <div
                            class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2">
                            @if (Auth::user()->role == 'Anggota')
                                <a href="/profile-anggota"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-user-circle text-lg text-orange-500"></i> Profil Saya
                                </a>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-gear text-lg text-gray-400"></i> Pengaturan
                                </a>
                            @elseif (Auth::user()->role == 'Petugas')
                                <a href="/profile-petugas"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-user-circle text-lg text-orange-500"></i> Profil Saya
                                </a>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-gear text-lg text-gray-400"></i> Pengaturan
                                </a>
                            @elseif (Auth::user()->role == 'Kepala_Perpus')
                                <a href="/profile-kepala-perpus"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-user-circle text-lg text-orange-500"></i> Profil Saya
                                </a>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 transition">
                                    <i class="ph-bold ph-gear text-lg text-gray-400"></i> Pengaturan
                                </a>
                            @endif
                            <hr class="my-2 border-gray-100">
                            <a href="/logout"
                                class="flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition font-semibold">
                                <i class="ph-bold ph-sign-out text-lg"></i> Keluar / Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-8 pb-8">
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://unpkg.com/flowbite@latest/dist/flowbite.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</body>

</html>
