@extends('layout.index')
@section('title', 'Dashboard Kepala Perpustakaan')
@section('page_title', 'Dashboard Kepala Perpustakaan')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header Dashboard -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">{{$page_title}}</h2>
        <p class="text-gray-500 text-sm">Selamat datang kembali, berikut ringkasan statistik hari ini.</p>
    </div>

    <!-- Statistik Section -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Total Buku -->
        <div class="bg-white rounded-3xl p-6 shadow-sm flex justify-between items-center border border-gray-100 transition-all hover:shadow-md">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Buku</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{$buku}}</h3>
                <div class="flex items-center text-green-500 text-xs mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+0.7%</span>
                </div>
            </div>
            <div class="flex flex-col items-end">
                <div class="bg-red-50 p-4 rounded-2xl">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <a href="#" class="text-[10px] text-gray-400 mt-2 flex items-center hover:text-red-500 transition-colors">
                    Lihat Detail 
                    <svg class="w-2 h-2 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Total Anggota -->
        <div class="bg-white rounded-3xl p-6 shadow-sm flex justify-between items-center border border-gray-100 transition-all hover:shadow-md">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total pengguna</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{$user}}</h3>
                <div class="flex items-center text-green-500 text-xs mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+1.3%</span>
                </div>
            </div>
            <div class="flex flex-col items-end">
                <div class="bg-emerald-50 p-4 rounded-2xl">
                    <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <a href="/pengguna" class="text-[10px] text-gray-400 mt-2 flex items-center hover:text-orange-500 transition-colors">
                    Lihat Detail 
                    <svg class="w-2 h-2 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Peminjaman Hari Ini -->
        <div class="bg-white rounded-3xl p-6 shadow-sm flex justify-between items-center border border-gray-100 transition-all hover:shadow-md">
            <div>
                <p class="text-gray-500 text-sm font-medium">Peminjaman Hari Ini</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{$hari_ini}}</h3>
                <div class="flex items-center text-orange-500 text-xs mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+2.3%</span>
                </div>
            </div>
            <div class="flex flex-col items-end">
                <div class="bg-orange-50 p-4 rounded-2xl">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <a href="#" class="text-[10px] text-gray-400 mt-2 flex items-center hover:text-orange-500 transition-colors">
                    Lihat Detail 
                    <svg class="w-2 h-2 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

    </section>
</div>
@endsection