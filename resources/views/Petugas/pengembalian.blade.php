@extends('layout.index')
@section('title', 'Pengembalian')
@section('page_title', 'Pengembalian')

@section('content')
    <div class="p-8">
        <div class="flex justify-between">
            <div class="mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Daftar pengembalian - Pending</h2>
                <p class="text-sm text-gray-500">Konfirmasi pengembalian dan kelola denda keterlambatan/kerusakan.</p>
            </div>
            <div class="mb-6">
                <button onclick="toggleModal('modalDenda')"
                    class="flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition duration-200 shadow-md">
                    <i class="ph ph-pencil-line text-xl"></i>
                    <span class="font-medium">Edit Harga Denda</span>
                </button>
            </div>
        </div>
        {{-- Modal Ganti Denda --}}

        <div id="modalDenda"
            class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">

            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md transform transition-all">
                <div class="flex items-center justify-between p-6 border-b">
                    <h3 class="text-xl font-bold text-slate-800">Ubah Harga Denda</h3>
                    <button onclick="toggleModal('modalDenda')" class="text-slate-400 hover:text-slate-600">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>

                <form action="/update-denda/{{$denda->id}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <label class="block text-sm font-semibold text-slate-700 mb-2 italic">
                            Settingan Buku Saat ini
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 font-medium">Rp</span>
                            <input type="number" name="harga_denda" value="{{ $denda->harga_denda }}"
                                class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                                placeholder="0" required>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 font-medium">Rp</span>
                            <input type="number" name="harga_denda" value="{{ $denda->harga_denda }}"
                                class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                                placeholder="0" required>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 p-6 bg-slate-50 rounded-b-xl">
                        <button type="button" onclick="toggleModal('modalDenda')"
                            class="px-4 py-2 text-slate-600 hover:bg-slate-200 rounded-lg font-medium transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium shadow-lg transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- TABLE AREA -->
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
                    @foreach ($pengembalian as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium">{{ $item->peminjaman->buku->kode_buku ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $item->peminjaman->anggota->nomer_induk ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-medium">{{ $item->peminjaman->anggota->nama_lengkap ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-orange-400 text-white px-4 py-1 rounded-full text-[11px]">menunggu</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button type="button"
                                    onclick="openReturnModal({
                                    id: '{{ $item->id }}',
                                    terlambat: {{ $item->total_hari_terlambat }},
                                    denda_harian: {{ $denda->harga_denda ?? 0 }},
                                    judul: '{{ $item->peminjaman->buku->judul_buku ?? 'N/A' }}',
                                    kode: '{{ $item->peminjaman->buku->kode_buku ?? 'N/A' }}',
                                    nama: '{{ $item->peminjaman->anggota->nama_lengkap ?? 'N/A' }}',
                                    nomer: '{{ $item->peminjaman->anggota->nomer_induk ?? 'N/A' }}',
                                    jatuh_tempo: '{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pengembalian)->format('d/m/Y') }}',
                                    dikembali: '{{ \Carbon\Carbon::parse($item->tanggal_kembalikan)->format('d/m/Y') }}'
                                })"
                                    class="bg-[#000080] text-white px-6 py-2 rounded-xl text-[11px] uppercase hover:bg-blue-900 transition shadow-md">
                                    Konfirmasi
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
                                    <p id="terlambat_label" class="text-[10px] uppercase font-bold text-green-400">
                                        Terlambat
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
                                Ringkasan Pembayaran</h3>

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
                                            class="w-full bg-white border border-gray-200 rounded-[1.5rem] pl-14 pr-6 py-4 text-2xl font-black text-[#000080] focus:ring-4 focus:ring-blue-100 outline-none transition shadow-inner">
                                    </div>
                                </div>

                                <div id="kembalian_container"
                                    class="hidden mt-4 p-5 bg-[#000080] rounded-[1.5rem] flex justify-between items-center text-white shadow-xl">
                                    <div>
                                        <p class="text-[9px] uppercase font-bold opacity-60 tracking-widest">Uang Kembalian
                                        </p>
                                        <p id="display_kembalian" class="text-xl font-black">Rp 0</p>
                                    </div>
                                    <div class="p-2 bg-white/20 rounded-full">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 grid grid-cols-2 gap-4">
                                <button type="button" onclick="closeReturnModal()"
                                    class="py-4 text-sm font-bold text-gray-400 hover:bg-gray-100 rounded-2xl transition">Batal</button>
                                <button type="submit"
                                    class="py-4 bg-[#000080] text-white text-sm font-bold rounded-2xl hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-blue-900/20">Konfirmasi
                                    Selesai</button>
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
    </div>

    <script>
        // State Global
        let state = {
            dendaPerHari: 0,
            hariTerlambat: 0,
            totalDenda: 0
        };

        const modal = document.getElementById('returnModal');

        function openReturnModal(data) {
            // Set Action Form
            document.getElementById('confirmForm').action = '/pengembalian-konfirmasi/' + data.id;

            // Simpan ke State
            state.dendaPerHari = data.denda_harian;
            state.hariTerlambat = data.terlambat;

            // --- LOGIKA WARNA MERAH JIKA TERLAMBAT ---
            const displayKembali = document.getElementById('display_kembali');

            // Fungsi untuk parse "dd/mm/yyyy" menjadi Date Object
            const parseDate = (dateStr) => {
                const [day, month, year] = dateStr.split('/');
                return new Date(year, month - 1, day);
            };

            const tglJatuhTempo = parseDate(data.jatuh_tempo);
            const tglKembali = parseDate(data.dikembali);

            // Jika Kembali melewati Jatuh Tempo, beri warna merah
            if (tglKembali > tglJatuhTempo) {
                displayKembali.classList.remove('text-gray-700');
                displayKembali.classList.add('text-red-600');
            } else {
                displayKembali.classList.remove('text-red-600');
                displayKembali.classList.add('text-gray-700');
            }
            // ------------------------------------------

            // Update Display Text
            document.getElementById('display_judul').innerText = data.judul;
            document.getElementById('display_kode').innerText = data.kode;
            document.getElementById('display_nama').innerText = data.nama;
            document.getElementById('display_nomer').innerText = data.nomer;
            document.getElementById('display_jatuh_tempo').innerText = data.jatuh_tempo;
            displayKembali.innerText = data.dikembali; // Menggunakan variabel yang sudah didefinisikan di atas
            document.getElementById('display_terlambat').innerText = data.terlambat + ' Hari';
            document.getElementById('display_denda_per_hari').innerText = 'Rp ' + data.denda_harian.toLocaleString() +
                '/hr';

            // Update Terlambat Badge Styling
            const badge = document.getElementById('terlambat_badge');
            const label = document.getElementById('terlambat_label');
            const text = document.getElementById('display_terlambat');

            if (data.terlambat > 0) {
                badge.className = 'p-4 rounded-2xl border bg-red-50 border-red-100';
                label.className = 'text-[10px] uppercase font-bold text-red-400';
                text.className = 'font-bold text-red-600';
            } else {
                badge.className = 'p-4 rounded-2xl border bg-green-50 border-green-100';
                label.className = 'text-[10px] uppercase font-bold text-green-400';
                text.className = 'font-bold text-green-600';
            }

            // Reset Inputs & Set Hidden Field
            document.getElementById('check_rusak').checked = false;
            document.getElementById('check_hilang').checked = false;
            document.getElementById('biaya_rusak').value = '';
            document.getElementById('biaya_hilang').value = '';
            document.getElementById('jumlah_bayar').value = '';
            document.getElementById('hidden_total_terlambat').value = data.terlambat; // Perbaikan di sini

            toggleDamageInfo();
            toggleLostInfo();
            calculateTotal();

            // Show Modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReturnModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function toggleDamageInfo() {
            const isChecked = document.getElementById('check_rusak').checked;
            const container = document.getElementById('input_rusak_container');
            const label = document.getElementById('label_rusak');
            const row = document.getElementById('row_rusak');

            if (isChecked) {
                container.classList.remove('hidden');
                label.classList.replace('border-gray-100', 'border-orange-500');
                label.classList.replace('bg-white', 'bg-orange-50');
                row.classList.replace('hidden', 'flex');
            } else {
                container.classList.add('hidden');
                label.classList.replace('border-orange-500', 'border-gray-100');
                label.classList.replace('bg-orange-50', 'bg-white');
                row.classList.replace('flex', 'hidden');
                document.getElementById('biaya_rusak').value = 0;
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
                document.getElementById('biaya_hilang').value = 0;
            }
            calculateTotal();
        }

        function calculateTotal() {
            const dendaTerlambat = state.hariTerlambat * state.dendaPerHari;
            const biayaRusak = parseInt(document.getElementById('biaya_rusak').value) || 0;
            const biayaHilang = parseInt(document.getElementById('biaya_hilang').value) || 0;

            state.totalDenda = dendaTerlambat + biayaRusak + biayaHilang;

            // Update Ringkasan UI
            document.getElementById('calc_terlambat_text').innerText =
                `${state.hariTerlambat} hari x Rp ${state.dendaPerHari.toLocaleString()}`;
            document.getElementById('calc_terlambat_total').innerText = `Rp ${dendaTerlambat.toLocaleString()}`;
            document.getElementById('calc_rusak_val').innerText = `+ Rp ${biayaRusak.toLocaleString()}`;
            document.getElementById('calc_hilang_val').innerText = `+ Rp ${biayaHilang.toLocaleString()}`;
            document.getElementById('display_total_tagihan').innerText = `Rp ${state.totalDenda.toLocaleString()}`;

            // Update Hidden Inputs untuk Submit ke Laravel
            document.getElementById('hidden_total_denda').value = state.totalDenda;
            document.getElementById('hidden_is_rusak').value = document.getElementById('check_rusak').checked ? 1 : 0;
            document.getElementById('hidden_is_hilang').value = document.getElementById('check_hilang').checked ? 1 : 0;
            document.getElementById('hidden_is_terlambat').value = state.hariTerlambat > 0 ? 1 : 0;

            // PERBAIKAN: Gunakan state.hariTerlambat
            document.getElementById('hidden_total_terlambat').value = state.hariTerlambat;

            calculateChange();
        }

        function calculateChange() {
            const bayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
            const container = document.getElementById('kembalian_container');

            if (bayar >= state.totalDenda && state.totalDenda > 0) {
                const kembalian = bayar - state.totalDenda;
                document.getElementById('display_kembalian').innerText = `Rp ${kembalian.toLocaleString()}`;
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }

        // Close modal on click outside
        window.onclick = function(event) {
            if (event.target == modal) {
                closeReturnModal();
            }
        }

        // Cek jika ada session sukses
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                customClass: {
                    popup: 'rounded-[2rem]', // Biar tetap membulat sesuai desainmu
                }
            });
        @endif

        // Cek jika ada session error
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                confirmButtonColor: '#000080',
                customClass: {
                    popup: 'rounded-[2rem]',
                }
            });
        @endif

        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex'); // Pastikan flex aktif saat muncul
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Opsional: Tutup modal kalau user klik di area hitam (backdrop)
        window.onclick = function(event) {
            const modal = document.getElementById('modalDenda');
            if (event.target == modal) {
                toggleModal('modalDenda');
            }
        }
    </script>
@endsection
