@extends('layout.index')
@section('title', 'denda buku')
@section('page_title', 'denda Buku')

@section('content')
    <div class="p-8">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Daftar denda - belum lunas</h2>
            <p class="text-sm text-gray-500">Konfirmasi pengembalian dan kelola denda keterlambatan/kerusakan.</p>
        </div>

        <!-- TABLE AREA -->
        <div class="grid gap-5">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-[12px] uppercase tracking-wider border-b">
                            <th class="px-6 py-4 font-medium">Kode Buku</th>
                            <th class="px-6 py-4 font-medium">NIK/NIS</th>
                            <th class="px-6 py-4 font-medium">Nama</th>
                            <th class="px-6 py-4 font-medium">Jatuh Tempo</th>
                            <th class="px-6 py-4 font-medium text-center">Status</th>
                            <th class="px-6 py-4 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[13px]">
                        @foreach ($denda as $item)
                            <tr>
                                <td class="px-6 py-4 font-medium">{{ $item->peminjaman->buku->kode_buku ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $item->peminjaman->anggota->nomer_induk ?? 'N/A' }}</td>
                                <td class="px-6 py-4 font-medium">{{ $item->peminjaman->anggota->nama_lengkap ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="bg-purple-100 text-purple-600 py-1.5 px-2 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                        Menunggu Pembayaran
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button type="button"
                                        onclick="openReturnModal({
                                        id: '{{ $item->id }}',
                                        terlambat: {{ $item->total_hari_terlambat }},
                                        denda_harian: {{ $dendaa->harga_denda ?? 0 }},
                                        sudah_bayar: {{ $item->jumlah_bayar ?? 0 }},
                                        jenis: '{{ $item->jenis }}',
                                        judul: '{{ $item->peminjaman->buku->judul_buku ?? 'N/A' }}',
                                        kode: '{{ $item->peminjaman->buku->kode_buku ?? 'N/A' }}',
                                        nama: '{{ $item->peminjaman->anggota->nama_lengkap ?? 'N/A' }}',
                                        nomer: '{{ $item->peminjaman->anggota->nomer_induk ?? 'N/A' }}',
                                        jatuh_tempo: '{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pengembalian)->format('d/m/Y') }}',
                                        dikembali: '{{ \Carbon\Carbon::parse($item->tanggal_kembalikan)->format('d/m/Y') }}'
                                        })"
                                        class="bg-[#000080] text-white px-6 py-2 rounded-xl text-[11px] uppercase hover:bg-blue-900 transition shadow-md">
                                        Hitung Denda
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('Petugas.denda-dibayar')
        </div>

        <!-- MODAL BOX (Hidden by Default via Inline Style) -->
        <div id="returnModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm">
            <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-5xl p-10 relative overflow-hidden">
                <form id="confirmForm" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Hidden Inputs -->
                    <input type="hidden" name="total_denda" id="hidden_total_denda">
                    <input type="hidden" name="is_rusak" id="hidden_is_rusak">
                    <input type="hidden" name="is_hilang" id="hidden_is_hilang">
                    <input type="hidden" name="is_terlambat" id="hidden_is_terlambat">
                    <input type="hidden" name="terlambat" id="hidden_total_terlambat">

                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Proses Pengembalian</h2>
                            <p class="text-gray-400 text-sm">Validasi data peminjaman dan kondisi buku</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="bg-blue-50 border border-blue-100 px-4 py-2 rounded-2xl flex flex-col items-end">
                                <span class="text-[9px] uppercase font-bold text-blue-400 tracking-widest">Tarif
                                    Denda</span>
                                <span id="display_denda_per_hari" class="text-blue-700 font-black text-lg">Rp 0/hr</span>
                            </div>
                            <button type="button" onclick="closeReturnModal()"
                                class="p-2 bg-gray-50 hover:bg-red-50 hover:text-red-500 rounded-full text-gray-400 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-10">
                        <!-- SISI KIRI -->
                        <div class="col-span-7 space-y-6">
                            <div class="grid grid-cols-2 gap-6 bg-gray-50 p-6 rounded-[2rem] border border-gray-100">
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-gray-400 mb-1">Buku</p>
                                    <p id="display_judul" class="font-bold text-gray-800 leading-tight"></p>
                                    <p id="display_kode" class="text-[11px] text-blue-600 font-medium mt-1"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-gray-400 mb-1">Peminjam</p>
                                    <p id="display_nama" class="font-bold text-gray-800 leading-tight"></p>
                                    <p id="display_nomer" class="text-[11px] text-blue-600 font-medium mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                                    <p class="text-[10px] uppercase font-bold text-gray-400">Jatuh Tempo</p>
                                    <p id="display_jatuh_tempo" class="font-bold text-gray-700"></p>
                                </div>
                                <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                                    <p class="text-[10px] uppercase font-bold text-gray-400">Tgl. Kembali</p>
                                    <p id="display_kembali" class="font-bold text-gray-700"></p>
                                </div>
                                <div id="terlambat_badge" class="p-4 rounded-2xl border bg-green-50 border-green-100">
                                    <p id="terlambat_label" class="text-[10px] uppercase font-bold text-green-400">Terlambat
                                    </p>
                                    <p id="display_terlambat" class="font-bold text-green-600">0 Hari</p>
                                </div>
                            </div>

                            <div class="space-y-3 pt-2">
                                <div class="group">
                                    <label id="label_rusak"
                                        class="flex items-center p-4 rounded-2xl border transition-all cursor-pointer shadow-sm border-gray-100 bg-white">
                                        <input type="checkbox" id="check_rusak" onchange="toggleDamageInfo()"
                                            class="w-5 h-5 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                        <div class="ml-4">
                                            <span class="block font-bold text-sm text-gray-700">Kondisi Buku Rusak</span>
                                            <span class="text-[10px] text-gray-400">Centang jika terdapat kerusakan
                                                fisik</span>
                                        </div>
                                    </label>
                                    <div id="input_rusak_container" class="hidden mt-2 pl-4">
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-orange-600">Rp</span>
                                            <input type="number" id="biaya_rusak" name="biaya_kerusakan"
                                                oninput="calculateTotal()" placeholder="Masukkan biaya perbaikan"
                                                class="w-full bg-white border border-orange-200 rounded-xl pl-12 pr-4 py-3 font-bold text-orange-700 focus:ring-2 focus:ring-orange-500 outline-none">
                                        </div>
                                    </div>
                                </div>

                                <div class="group">
                                    <label id="label_hilang"
                                        class="flex items-center p-4 rounded-2xl border transition-all cursor-pointer shadow-sm border-gray-100 bg-white">
                                        <input type="checkbox" id="check_hilang" onchange="toggleLostInfo()"
                                            class="w-5 h-5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        <div class="ml-4">
                                            <span class="block font-bold text-sm text-gray-700">Buku Hilang</span>
                                            <span class="text-[10px] text-gray-400">Centang jika anggota menghilangkan
                                                buku</span>
                                        </div>
                                    </label>
                                    <div id="input_hilang_container" class="hidden mt-2 pl-4">
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-red-600">Rp</span>
                                            <input type="number" id="biaya_hilang" name="biaya_kehilangan"
                                                oninput="calculateTotal()" placeholder="Harga ganti rugi buku"
                                                class="w-full bg-white border border-red-200 rounded-xl pl-12 pr-4 py-3 font-bold text-red-700 focus:ring-2 focus:ring-red-500 outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SISI KANAN (RINGKASAN) -->
                        <div class="col-span-5 bg-gray-50 rounded-[2.5rem] p-8 border border-gray-100 flex flex-col">
                            <h3 class="font-bold text-gray-800 mb-6 uppercase text-[10px] tracking-[0.2em] text-center">
                                Ringkasan Pembayaran
                            </h3>

                            <div class="flex-1 space-y-4">
                                <div
                                    class="flex justify-between items-center text-sm p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                    <div>
                                        <p class="text-gray-400 text-[10px] uppercase font-bold">Denda Terlambat</p>
                                        <p id="calc_terlambat_text" class="text-xs font-medium text-gray-600">0 hari x Rp
                                            0</p>
                                    </div>
                                    <span id="calc_terlambat_total" class="font-bold text-gray-700">Rp 0</span>
                                </div>

                                <div id="row_rusak"
                                    class="hidden justify-between items-center text-sm p-3 bg-orange-50 rounded-xl border border-orange-100">
                                    <span class="text-orange-600 font-bold text-[10px] uppercase">Biaya Rusak</span>
                                    <span id="calc_rusak_val" class="font-bold text-orange-700">+ Rp 0</span>
                                </div>

                                <div id="row_hilang"
                                    class="hidden justify-between items-center text-sm p-3 bg-red-50 rounded-xl border border-red-100">
                                    <span class="text-red-600 font-bold text-[10px] uppercase">Biaya Hilang</span>
                                    <span id="calc_hilang_val" class="font-bold text-red-700">+ Rp 0</span>
                                </div>

                                <div class="pt-6 border-t border-dashed border-gray-300 flex justify-between items-end">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total
                                        Tagihan</span>
                                    <span id="display_total_tagihan" class="text-3xl font-black text-[#000080]">Rp
                                        0</span>
                                </div>

                                <div class="mt-6">
                                    <label class="text-[10px] uppercase font-bold text-gray-400 mb-2 block">Uang Diterima
                                        (Tunai)</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-5 top-1/2 -translate-y-1/2 text-xl font-bold text-gray-300">Rp</span>
                                        <input type="number" id="jumlah_bayar" name="jumlah_bayar"
                                            oninput="calculateChange()"
                                            class="w-full bg-white border border-gray-200 rounded-[1.5rem] pl-14 pr-6 py-4 text-2xl font-black text-[#000080] focus:ring-4 focus:ring-blue-100 outline-none transition shadow-inner"
                                            placeholder="0">
                                    </div>
                                </div>

                                <div id="pembayaran_status_container"
                                    class="hidden mt-4 p-5 rounded-[1.5rem] flex justify-between items-center shadow-xl transition-all duration-300">
                                    <div>
                                        <p id="pembayaran_label"
                                            class="text-[9px] uppercase font-bold opacity-70 tracking-widest">Kembalian</p>
                                        <p id="display_status_pembayaran" class="text-xl font-black">Rp 0</p>
                                    </div>
                                    <div id="pembayaran_icon" class="p-2 bg-white/20 rounded-full">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 grid grid-cols-2 gap-4">
                                <button type="button" onclick="closeReturnModal()"
                                    class="py-4 text-sm font-bold text-gray-400 hover:bg-gray-100 rounded-2xl transition">Batal</button>
                                <button type="submit"
                                    class="py-4 bg-[#000080] text-white text-sm font-bold rounded-2xl hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-blue-900/20">
                                    Konfirmasi Selesai
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if (session('success'))
            <div id="alert-success"
                class="fixed top-5 right-5 z-[1000] bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 animate-bounce">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('alert-success').remove();
                }, 4000);
            </script>
        @endif

        @if (session('error'))
            <div id="alert-error"
                class="fixed top-5 right-5 z-[1000] bg-red-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('alert-error').remove();
                }, 4000);
            </script>
        @endif

        <div id="modalDetail"
            class="fixed inset-0 z-[1000] hidden bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4">
            <div
                class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col">

                <div class="p-8 border-b flex justify-between items-center bg-gray-50/50">
                    <div>
                        <h2 class="text-xl text-slate-800 tracking-tight italic">DETAIL TRANSAKSI</h2>
                        <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">Informasi lengkap
                            pengembalian &
                            denda</p>
                    </div>
                    <button onclick="closeDetailModalSelesai()"
                        class="bg-white border p-2 px-4 rounded-xl hover:bg-red-50 hover:text-red-500 transition-colors font-bold text-xs uppercase">Tutup</button>
                </div>

                <div class="p-8 overflow-y-auto space-y-10 flex-1 custom-scrollbar">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-8">
                            <section>
                                <h3 class="text-[10px] uppercase text-blue-500 tracking-[0.2em] mb-4">Profil Peminjam</h3>
                                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100 space-y-3">
                                    <div class="flex justify-between border-b border-slate-200/50 pb-2">
                                        <span class="text-xs text-slate-400 font-bold uppercase">Nama</span>
                                        <span id="view_nama" class="text-sm font-bold text-slate-700 text-right"></span>
                                    </div>
                                    <div class="flex justify-between border-b border-slate-200/50 pb-2">
                                        <span class="text-xs text-slate-400 font-bold uppercase">NIS/NIK</span>
                                        <span id="view_nis" class="text-sm font-medium text-slate-600"></span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-bold uppercase mb-1">Alamat</span>
                                        <span id="view_alamat"
                                            class="text-xs text-slate-500 leading-relaxed italic"></span>
                                    </div>
                                </div>
                            </section>

                            <section>
                                <h3 class="text-[10px] uppercase text-amber-500 tracking-[0.2em] mb-4">Informasi Buku</h3>
                                <div class="bg-amber-50/30 rounded-2xl p-5 border border-amber-100/50 space-y-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="bg-white p-3 rounded-xl border border-amber-200 text-amber-600 shadow-sm">
                                            <i class="ph-bold ph-book text-xl"></i>
                                        </div>
                                        <div>
                                            <p id="view_judul_buku" class="text-sm text-slate-800 leading-tight"></p>
                                            <p id="view_kode_buku"
                                                class="text-[11px] font-bold text-amber-600 uppercase tracking-tighter">
                                            </p>
                                        </div>
                                    </div>
                                    <div class="pt-3 flex justify-between text-[11px] font-medium text-slate-400">
                                        <span>Penulis: <b id="view_penulis" class="text-slate-600"></b></span>
                                        <span id="view_tahun"></span>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="space-y-8">
                            <section>
                                <h3 class="text-[10px] uppercase text-purple-500 tracking-[0.2em] mb-4">Timeline
                                    Pengembalian
                                </h3>
                                <div class="grid grid-cols-2 gap-3 font-bold text-center">
                                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                        <p class="text-[9px] text-slate-400 uppercase mb-1">Pinjam</p>
                                        <p id="view_tgl_pinjam" class="text-xs text-slate-700"></p>
                                    </div>
                                    <div class="bg-red-50 rounded-2xl p-4 border border-red-100">
                                        <p class="text-[9px] text-red-400 uppercase mb-1">Jatuh Tempo</p>
                                        <p id="view_tgl_tempo" class="text-xs text-red-600"></p>
                                    </div>
                                    <div
                                        class="bg-blue-50 rounded-2xl p-4 border border-blue-100 col-span-2 flex justify-between items-center">
                                        <div class="text-left">
                                            <p class="text-[9px] text-blue-400 uppercase">Kembali Realitas</p>
                                            <p id="view_tgl_kembali" class="text-xs text-blue-700"></p>
                                        </div>
                                        <div class="bg-white px-3 py-1 rounded-full border border-blue-200">
                                            <span id="view_terlambat" class="text-[10px] text-blue-600"></span>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section>
                                <h3 class="text-[10px] uppercase text-emerald-500 tracking-[0.2em] mb-4">Ringkasan Keuangan
                                </h3>
                                <div class="bg-slate-900 rounded-[1.5rem] p-6 shadow-xl text-white space-y-4">
                                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase">Total Tagihan</span>
                                        <span id="view_total_denda" class="text-lg text-white"></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase">Dibayarkan</span>
                                        <span id="view_bayar" class="text-sm font-bold text-emerald-400"></span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2">
                                        <span id="label_finance" class="text-[10px] font-bold uppercase">Status</span>
                                        <span id="view_finance_result" class="text-sm"></span>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // =========================
        // STATE GLOBAL
        // =========================
        let state = {
            dendaPerHari: 0,
            hariTerlambat: 0,
            totalDenda: 0,
            sudahBayar: 0
        };

        const modal = document.getElementById('returnModal');

        // =========================
        // OPEN MODAL
        // =========================
        function openReturnModal(data) {
            // 1. Sinkronkan State Global dari Data Tombol
            state.dendaPerHari = parseInt(data.denda_harian) || 0;
            state.hariTerlambat = parseInt(data.terlambat) || 0;
            state.sudahBayar = parseInt(data.sudah_bayar) || 0;

            // 2. Update Informasi Display di Modal
            document.getElementById('display_denda_per_hari').innerText = `Rp ${state.dendaPerHari.toLocaleString()}/hr`;
            document.getElementById('display_judul').innerText = data.judul;
            document.getElementById('display_kode').innerText = data.kode;
            document.getElementById('display_nama').innerText = data.nama;
            document.getElementById('display_nomer').innerText = data.nomer;
            document.getElementById('display_jatuh_tempo').innerText = data.jatuh_tempo;
            document.getElementById('display_kembali').innerText = data.dikembali;
            document.getElementById('display_terlambat').innerText = `${state.hariTerlambat} Hari`;

            // Atur warna badge terlambat
            const badge = document.getElementById('terlambat_badge');
            const label = document.getElementById('terlambat_label');
            const text = document.getElementById('display_terlambat');

            if (state.hariTerlambat > 0) {
                badge.className = "p-4 rounded-2xl border bg-red-50 border-red-100";
                label.className = "text-[10px] uppercase font-bold text-red-400";
                text.className = "font-bold text-red-600";
            } else {
                badge.className = "p-4 rounded-2xl border bg-green-50 border-green-100";
                label.className = "text-[10px] uppercase font-bold text-green-400";
                text.className = "font-bold text-green-600";
            }

            // Set URL Form Update (Sesuaikan route)
            document.getElementById('confirmForm').action = `/denda-konfirmasi/${data.id}`;

            // 3. Logika Auto-check Kondisi (Rusak/Hilang)
            const checkRusak = document.getElementById('check_rusak');
            const checkHilang = document.getElementById('check_hilang');
            const inputRusak = document.getElementById('biaya_rusak');
            const inputHilang = document.getElementById('biaya_hilang');

            // Reset awal
            checkRusak.checked = false;
            checkHilang.checked = false;
            inputRusak.value = '';
            inputHilang.value = '';

            // Jika di DB statusnya rusak/hilang, otomatis centang & isi nominal denda lama
            if (data.jenis === 'rusak') {
                checkRusak.checked = true;
                inputRusak.value = data.denda_harian;
            } else if (data.jenis === 'hilang') {
                checkHilang.checked = true;
                inputHilang.value = data.denda_harian;
            }

            // Jalankan toggle untuk mengatur tampilan UI container input
            toggleDamageInfo();
            toggleLostInfo();

            // Hitung Total Akhir
            calculateTotal();

            // Munculkan Modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // =========================
        // CLOSE MODAL
        // =========================
        function closeReturnModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('confirmForm').reset();
        }

        // =========================
        // TOGGLE UI KONDISI BUKU
        // =========================
        function toggleDamageInfo() {
            const isChecked = document.getElementById('check_rusak').checked;
            const container = document.getElementById('input_rusak_container');
            const label = document.getElementById('label_rusak');
            const row = document.getElementById('row_rusak');

            if (isChecked) {
                container.classList.remove('hidden');
                label.classList.add('border-orange-500', 'bg-orange-50');
                row.classList.replace('hidden', 'flex');
            } else {
                container.classList.add('hidden');
                label.classList.remove('border-orange-500', 'bg-orange-50');
                row.classList.replace('flex', 'hidden');
                document.getElementById('biaya_rusak').value = '';
            }
            calculateTotal();
        }

        function toggleLostInfo() {
            const isChecked = document.getElementById('check_hilang').checked;
            const container = document.getElementById('input_hilang_container');
            const label = document.getElementById('label_hilang');
            const row = document.getElementById('row_hilang');

            if (isChecked) {
                container.classList.remove('hidden');
                label.classList.replace('border-gray-100', 'border-red-500');
                label.classList.replace('bg-white', 'bg-red-50');
                row.classList.replace('hidden', 'flex');
            } else {
                container.classList.add('hidden');
                label.classList.replace('border-red-500', 'border-gray-100');
                label.classList.replace('bg-red-50', 'bg-white');
                row.classList.replace('flex', 'hidden');
                document.getElementById('biaya_hilang').value = '';
            }
            calculateTotal();
        }

        // =========================
        // CORE CALCULATION
        // =========================
        function calculateTotal() {
            const dendaTerlambat = state.hariTerlambat * state.dendaPerHari;
            const biayaRusak = parseInt(document.getElementById('biaya_rusak').value) || 0;
            const biayaHilang = parseInt(document.getElementById('biaya_hilang').value) || 0;

            const tagihanKotor = dendaTerlambat + biayaRusak + biayaHilang;

            // Final denda adalah total tagihan dikurangi yang sudah dibayar (jika ada cicilan sebelumnya)
            state.totalDenda = Math.max(0, tagihanKotor - state.sudahBayar);

            // Update UI Ringkasan (Kanan)
            document.getElementById('calc_terlambat_text').innerText =
                `${state.hariTerlambat} hari x Rp ${state.dendaPerHari.toLocaleString()}`;
            document.getElementById('calc_terlambat_total').innerText = `Rp ${dendaTerlambat.toLocaleString()}`;
            document.getElementById('calc_rusak_val').innerText = `+ Rp ${biayaRusak.toLocaleString()}`;
            document.getElementById('calc_hilang_val').innerText = `+ Rp ${biayaHilang.toLocaleString()}`;
            document.getElementById('display_total_tagihan').innerText = `Rp ${state.totalDenda.toLocaleString()}`;

            // Masukkan ke Hidden Input untuk dikirim ke Controller
            document.getElementById('hidden_total_denda').value = state.totalDenda;
            document.getElementById('hidden_is_rusak').value = document.getElementById('check_rusak').checked ? 1 : 0;
            document.getElementById('hidden_is_hilang').value = document.getElementById('check_hilang').checked ? 1 : 0;
            document.getElementById('hidden_is_terlambat').value = state.hariTerlambat > 0 ? 1 : 0;
            document.getElementById('hidden_total_terlambat').value = state.hariTerlambat;

            calculateChange();
        }

        function calculateChange() {
            const bayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
            const container = document.getElementById('pembayaran_status_container');
            const label = document.getElementById('pembayaran_label');
            const display = document.getElementById('display_status_pembayaran');
            const icon = document.getElementById('pembayaran_icon');

            if (bayar <= 0) {
                container.classList.add('hidden');
                return;
            }

            container.classList.remove('hidden');
            const selisih = bayar - state.totalDenda;

            if (selisih >= 0) {
                container.className =
                    "mt-4 p-5 rounded-[1.5rem] flex justify-between items-center text-white shadow-xl bg-emerald-500 transition-all duration-300";
                label.innerText = "UANG KEMBALIAN";
                display.innerText = "Rp " + selisih.toLocaleString();
                icon.innerHTML =
                    `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>`;
            } else {
                container.className =
                    "mt-4 p-5 rounded-[1.5rem] flex justify-between items-center text-white shadow-xl bg-red-500 transition-all duration-300";
                label.innerText = "KEKURANGAN";
                display.innerText = "- Rp " + Math.abs(selisih).toLocaleString();
                icon.innerHTML =
                    `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
            }
        }

        // Close Modal when clicking background
        window.addEventListener('click', function(event) {
            if (event.target === modal) closeReturnModal();
        });

        // Form Validation before submit
        document.getElementById('confirmForm').addEventListener('submit', function(e) {
            const bayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
            if (state.totalDenda > 0 && bayar < state.totalDenda) {
                if (!confirm("Pembayaran belum lunas. Tetap simpan?")) {
                    e.preventDefault();
                }
            }
        });


        //fungsi denda_selesai
        const modalDetail = document.getElementById('modalDetail');
        const modalContent = modalDetail.querySelector('.relative');

        function openDetailModalSelesai(data) {
            // Anggota
            document.getElementById('view_nis').innerText = data.nis;
            document.getElementById('view_nama').innerText = data.nama;
            document.getElementById('view_alamat').innerText = data.alamat;

            // Timeline
            document.getElementById('view_tgl_pinjam').innerText = data.tgl_pinjam;
            document.getElementById('view_tgl_tempo').innerText = data.tgl_tempo;
            document.getElementById('view_tgl_kembali').innerText = data.tgl_dikembalikan;
            document.getElementById('view_terlambat').innerText = data.terlambat + ' Hari Terlambat';

            // Buku
            document.getElementById('view_kode_buku').innerText = data.kode_buku;
            document.getElementById('view_judul_buku').innerText = data.judul_buku;
            document.getElementById('view_penulis').innerText = data.penulis;
            document.getElementById('view_tahun').innerText = data.tahun_terbit;

            // Finance
            document.getElementById('view_total_denda').innerText = formatRupiah(data.total_denda);
            document.getElementById('view_bayar').innerText = formatRupiah(data.jumlah_bayar);

            const labelFinance = document.getElementById('label_finance');
            const resFinance = document.getElementById('view_finance_result');

            if (data.sisa_denda > 0) {
                labelFinance.innerText = "SISA HUTANG";
                labelFinance.classList.add('text-red-400');
                resFinance.innerText = formatRupiah(data.sisa_denda);
                resFinance.classList.add('text-red-400');
                resFinance.classList.remove('text-emerald-400');
            } else {
                labelFinance.innerText = "UANG KEMBALI";
                labelFinance.classList.add('text-emerald-400');
                resFinance.innerText = formatRupiah(data.kembalian);
                resFinance.classList.add('text-emerald-400');
                resFinance.classList.remove('text-red-400');
            }

            modalDetail.classList.remove('hidden');
            modalDetail.classList.add('flex');
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        }

        function closeDetailModalSelesai() {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modalDetail.classList.replace('flex', 'hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        modalDetail.addEventListener('click', (e) => {
            if (e.target === modalDetail) closeDetailModalSelesai();
        });
    </script>
@endsection
