@extends('layout.index')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
<div class="bg-white p-6 rounded-3xl shadow-md border border-gray-100 flex items-center justify-between transition-transform hover:scale-[1.02]">
        <div>
            <p class="text-sm font-medium text-gray-600 mb-1">Peminjam</p>
            <h3 class="text-4xl font-extrabold text-gray-800">27</h3>
            <p class="text-xs text-teal-600 mt-1 flex items-center gap-1">
                <i class="ph-bold ph-trend-up"></i> +1.3%
            </p>
        </div>
        <div class="w-20 h-20 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-500 shadow-inner">
            <i class="ph-fill ph-users text-4xl"></i>
        </div>
        <a href="#" class="absolute bottom-4 right-6 text-xs text-gray-400 hover:text-orange-500 transition flex items-center gap-1">
            Lihat Detail <i class="ph-bold ph-caret-right text-[10px]"></i>
        </a>
    </div>

    
<div class="bg-white p-6 rounded-3xl shadow-md border border-gray-100 flex items-center justify-between transition-transform hover:scale-[1.02] relative">
        <div>
            <p class="text-sm font-medium text-gray-600 mb-1">Pengembalian</p>
            <h3 class="text-4xl font-extrabold text-gray-800">15</h3>
            <p class="text-xs text-teal-600 mt-1 flex items-center gap-1">
                <i class="ph-bold ph-trend-up"></i> +2.3%
            </p>
        </div>
        <div class="w-20 h-20 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-500 shadow-inner">
            <i class="ph-fill ph-calendar-check text-4xl"></i>
        </div>
        <a href="#" class="absolute bottom-4 right-6 text-xs text-gray-400 hover:text-orange-500 transition flex items-center gap-1">
            Lihat Detail <i class="ph-bold ph-caret-right text-[10px]"></i>
        </a>
    </div>

    
<div class="bg-white p-6 rounded-3xl shadow-md border border-gray-100 flex items-center justify-between transition-transform hover:scale-[1.02] relative">
        <div>
            <p class="text-sm font-medium text-gray-600 mb-1">Buku</p>
            <h3 class="text-4xl font-extrabold text-gray-800">14</h3>
            <p class="text-xs text-teal-600 mt-1 flex items-center gap-1">
                <i class="ph-bold ph-trend-up"></i> +0.7%
            </p>
        </div>
        <div class="w-20 h-20 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 shadow-inner">
            <i class="ph-fill ph-books text-4xl"></i>
        </div>
        <a href="#" class="absolute bottom-4 right-6 text-xs text-gray-400 hover:text-orange-500 transition flex items-center gap-1">
            Lihat Detail <i class="ph-bold ph-caret-right text-[10px]"></i>
        </a>
    </div>
</div>

@endsection