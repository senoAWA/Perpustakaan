@extends('layout.index')

@section('title', 'Katalog Buku')
@section('page_title', 'E-Library Katalog')

@section('content')
    {{-- Search Section --}}
    <div class="flex justify-between items-center mb-12">
        <h2 class="text-2xl font-bold text-gray-800 hidden md:block">Koleksi Buku</h2>

        <form action="/daftar-buku" method="GET" class="flex w-full md:w-auto gap-2">
            <div class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..."
                    class="border-2 border-gray-100 bg-white rounded-xl px-5 py-2.5 w-full md:w-80 outline-none focus:border-red-700 focus:ring-4 focus:ring-orange-100 transition-all duration-300 shadow-sm">
            </div>
            <button type="submit"
                class="bg-red-700 hover:bg-red-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-orange-200 transition-all active:scale-95">
                <i class="ph ph-magnifying-glass mr-1"></i> Cari
            </button>
        </form>
    </div>

    {{-- Grid Buku --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach ($buku as $b)
            <a href="/detail-buku/{{ $b->id }}"
                class="group bg-white border border-gray-100 p-4 rounded-[2rem] flex flex-col hover:shadow-[0_20px_50px_rgba(0,0,0,0.05)] transition-all duration-500 relative overflow-hidden cursor-pointer">

                {{-- Badge Status --}}
                @if ($b->stock_buku < 1)
                    <span
                        class="absolute top-6 right-6 bg-red-500/90 backdrop-blur-sm text-white text-[10px] uppercase tracking-wider font-black px-3 py-1 rounded-lg z-20 shadow-sm">Habis</span>
                @else
                    <span
                        class="absolute top-6 right-6 bg-emerald-500/90 backdrop-blur-sm text-white text-[10px] uppercase tracking-wider font-black px-3 py-1 rounded-lg z-20 shadow-sm">Tersedia</span>
                @endif

                {{-- Kontainer Gambar --}}
                <div class="relative w-full aspect-[3/4] rounded-2xl mb-4 overflow-hidden shadow-sm">
                    <img src="{{ asset('storage/' . $b->cover_image) }}"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">

                    {{-- Overlay Hover (Efek visual saja) --}}
                    <div
                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="px-2 pb-2 text-left">
                    <h3
                        class="font-bold text-gray-800 text-sm md:text-base leading-snug line-clamp-2 group-hover:text-orange-600 transition-colors">
                        {{ $b->judul_buku }}
                    </h3>
                    <div class="flex items-center gap-2 mt-2">
                        <div class="w-5 h-[2px] bg-orange-300"></div>
                        <p class="text-[11px] text-gray-500 font-semibold uppercase tracking-wide truncate">
                            {{ $b->penulis }}
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="mt-auto pt-3 px-2 border-t border-gray-50 flex justify-between items-center">
                    <span class="text-[10px] text-gray-400">Stok: <b
                            class="{{ $b->stock_buku < 1 ? 'text-red-500' : 'text-gray-700' }}">{{ $b->stock_buku }}</b></span>
                    <div class="flex gap-1">
                        <div class="w-1.5 h-1.5 rounded-full bg-orange-400 opacity-50"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-orange-400"></div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection
