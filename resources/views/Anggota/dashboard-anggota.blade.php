@extends('layout.index')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
<div class="bg-white p-6 rounded-3xl shadow-md border border-gray-100 flex items-center justify-between transition-transform hover:scale-[1.02] relative">
        <div>
            <p class="text-sm font-medium text-gray-600 mb-1">di pinjam</p>
            <h3 class="text-4xl font-extrabold text-gray-800">{{ $peminjaman }}</h3>
            <p class="text-xs text-teal-600 mt-1 flex items-center gap-1">
                <i class="ph-bold ph-trend-up"></i> 
            </p>
        </div>
        <div class="w-20 h-20 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-500 shadow-inner">
            <i class="ph-fill ph-users text-4xl"></i>
        </div>
        <a href="/peminjaman" class="absolute bottom-4 right-6 text-xs text-gray-400 hover:text-orange-500 transition flex items-center gap-1">
            Lihat Detail <i class="ph-bold ph-caret-right text-[10px]"></i>
        </a>
    </div>

    
<div class="bg-white p-6 rounded-3xl shadow-md border border-gray-100 flex items-center justify-between transition-transform hover:scale-[1.02] relative">
        <div>
            <p class="text-sm font-medium text-gray-600 mb-1">di kembalikan</p>
            <h3 class="text-4xl font-extrabold text-gray-800">{{ $pengembalian }}</h3>
            <p class="text-xs text-teal-600 mt-1 flex items-center gap-1">
                <i class="ph-bold ph-trend-up"></i> 
            </p>
        </div>
        <div class="w-20 h-20 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-500 shadow-inner">
            <i class="ph-fill ph-calendar-check text-4xl"></i>
        </div>
        <a href="/peminjaman" class="absolute bottom-4 right-6 text-xs text-gray-400 hover:text-orange-500 transition flex items-center gap-1">
            Lihat Detail <i class="ph-bold ph-caret-right text-[10px]"></i>
        </a>
    </div>

    
        <div class="bg-[#ba1c1c] p-6 rounded-[32px] transition-transform hover:scale-[1.02] relative">
            <div class="flex flex-col gap-4">
                <span class="text-[20px] text-[#FFFFFF]">Kelengkapan Profile <br> Anda</span>
                <span class="text-5xl text-[#FFFFFF]">{{ $total }}%</span>
                <span class="text-[#FFFFFF90] text-[10px]">
                    *Lengkapi Profile Anda Agar Petugas Bisa Cepat
                    Konfirmasi Peminjaman Anda!
                </span>
            </div>
        </div>
@endsection