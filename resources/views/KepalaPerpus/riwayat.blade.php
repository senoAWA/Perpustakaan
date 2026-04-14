@extends('layout.index')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto space-y-12">
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="ph-bold ph-archive text-indigo-600"></i>
                    Laporan Aktivitas Perpustakaan
                </h1>
                <p class="text-sm text-gray-500">Rekapitulasi menyeluruh data transaksi buku.</p>
            </div>
            <a href="/export-pdf" class="inline-flex items-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all shadow-sm gap-2">
                <i class="ph-bold ph-file-pdf text-lg"></i>
                Export PDF
            </a>
        </div>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                        Buku Sedang Dipinjam
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Daftar buku yang belum dikembalikan oleh anggota.</p>
                </div>
                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">{{ $dipinjam->count() }} Data</span>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Buku & Anggota</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tanggal Pinjam</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tenggat Kembali</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tenggat Jatuh Tempo</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse ($dipinjam as $item)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $item->buku->judul_buku }}</div>
                                    <div class="text-xs text-gray-500">Peminjam: {{ $item->anggota->nama_lengkap }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-medium text-amber-600">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 text-[10px] font-bold bg-blue-100 text-blue-700 border border-blue-200 rounded-full uppercase">Dipinjam</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada buku yang dipinjam.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="w-2 h-6 bg-green-500 rounded-full"></span>
                        Buku Sudah Dikembalikan
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Daftar buku yang sudah aman tersimpan kembali di rak.</p>
                </div>
                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">{{ $dikembalikan->count() }} Data</span>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Buku & Anggota</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tgl Pinjam</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tgl Jatuh Tempo</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Tgl Kembali</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse ($dikembalikan as $item)
                            <tr class="hover:bg-green-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $item->buku->judul_buku }}</div>
                                    <div class="text-xs text-gray-500">Peminjam: {{ $item->anggota->nama_lengkap }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d M Y') }}</td>
                                
                                @php
                                    $tglKembali = \Carbon\Carbon::parse($item->pengembalian->tanggal_kembalikan ?? '00-00-00');
                                    $tglJatuhTempo = \Carbon\Carbon::parse($item->tanggal_pengembalian ?? '00-00-00');
                                    $isLate = $tglKembali->gt($tglJatuhTempo);
                                @endphp

                                <td class="px-6 py-4 font-bold {{ $isLate ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $tglKembali->format('d M Y') }}
                                    @if($isLate) <span class="text-[10px] block font-normal">(Terlambat)</span> @endif
                                </td>
                                
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 rounded-full uppercase">Kembali</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat pengembalian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
                        Denda Lunas
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Catatan pembayaran denda yang telah selesai.</p>
                </div>
                <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold">{{ $lunas->count() }} Transaksi</span>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Nama Anggota</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600">Buku</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600 text-right">Nominal Denda</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase text-gray-600 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse ($lunas as $item)
                            <tr class="hover:bg-emerald-50/50 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $item->peminjaman->anggota->nama_lengkap }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $item->peminjaman->buku->judul_buku }}</td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-emerald-600 font-bold uppercase text-[10px]">
                                        <i class="ph-fill ph-check-circle text-lg"></i> Lunas
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Tidak ada catatan pembayaran denda.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection