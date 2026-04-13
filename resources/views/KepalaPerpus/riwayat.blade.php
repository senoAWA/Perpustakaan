@extends('layout.index')
@section('content')
@section('page_title', 'Riwayat Peminjaman Buku')
@section('title', 'Riwayat Peminjaman Buku')
@php

    // dd($riwayat);
@endphp
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="ph-bold ph-clock-counter-clockwise text-blue-600"></i>
                    Riwayat Aktivitas
                </h1>
                <p class="text-sm text-gray-500">Pantau semua data peminjaman dan pengembalian buku.</p>
            </div>

        <a href="/export-pdf"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all shadow-sm gap-2">
                <i class="ph-bold ph-file-pdf text-lg"></i>
                Cetak Laporan PDF
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-600">Buku & Anggota</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-600">Petugas</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-600">Tanggal</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-600 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($riwayat as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900">{{ $item->buku->judul_buku }}</span>
                                        <span class="text-xs text-gray-500 flex items-center gap-1">
                                            <i class="ph ph-user"></i> {{ $item->anggota->nama_lengkap }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600 flex items-center gap-1">
                                        <i class="ph ph-identification-card"></i>
                                        {{ $item->petugas->nama_lengkap ?? 'Sistem' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <div class="text-gray-900 flex items-center gap-1">
                                            <i class="ph ph-calendar-check text-green-600"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                        </div>
                                        <div class="text-gray-400 text-xs flex items-center gap-1">
                                            <i class="ph ph-calendar-x"></i>
                                            {{ optional($item->pengembalian)->tanggal_kembalikan
                                                ? \Carbon\Carbon::parse($item->pengembalian->tanggal_kembalikan)->format('d M Y')
                                                : 'Belum Kembali' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                            'dipinjam' => 'bg-blue-100 text-blue-700 border-blue-200',
                                            'dikembalikan' => 'bg-green-100 text-green-700 border-green-200',
                                            'ditolak' => 'bg-red-100 text-red-700 border-red-200',
                                            'menunggu_konfirmasi' => 'bg-purple-100 text-purple-700 border-purple-200',
                                            'menunggu_pembayaran' => 'bg-orange-100 text-orange-700 border-orange-200',
                                        ];
                                        $class = $statusClasses[$item->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="px-3 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full border {{ $class }}">
                                        {{ str_replace('_', ' ', $item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($riwayat->isEmpty())
                <div class="text-center py-12">
                    <i class="ph ph-folder-open text-5xl text-gray-300"></i>
                    <p class="mt-2 text-gray-500">Belum ada riwayat peminjaman.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
