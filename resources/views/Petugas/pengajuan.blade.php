@extends('layout.index')
@section('title', 'Pengajuan Peminjaman')
@section('page_title', 'Pengajuan Peminjaman')

@section('content')
    <div class="p-6 bg-white rounded-3xl shadow-sm border border-gray-100">
        <!-- Header Tabel -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Daftar Pengajuan - Pending</h2>
                <p class="text-gray-500 text-xs mt-1">Konfirmasi pengajuan ataupun tolak pengajuan</p>
            </div>
            <!-- Search Bar -->
            <div class="flex gap-2">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text" placeholder="Cari kode, nama..."
                        class="pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-gray-200 transition">
                </div>
                <button
                    class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-black transition">Cari</button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-gray-400 text-[11px] uppercase tracking-wider border-b border-gray-50">
                        <th class="px-4 py-4 font-medium">Kode Buku</th>
                        <th class="px-4 py-4 font-medium">Judul Buku</th>
                        <th class="px-4 py-4 font-medium">NIK/Nis</th>
                        <th class="px-4 py-4 font-medium">Nama Peminjam</th>
                        <th class="px-4 py-4 font-medium">Tanggal Pinjam</th>
                        <th class="px-4 py-4 font-medium text-center">Detail</th>
                        <th class="px-4 py-4 font-medium text-center">Status</th>
                        <th class="px-4 py-4 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                    @foreach ($pengajuan as $p)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-4 font-medium text-gray-600">{{ $p->buku->kode_buku }}</td>
                            <td class="px-4 py-4 italic">{{ $p->buku->judul_buku }}</td>
                            <td class="px-4 py-4">{{ $p->anggota->nomer_induk }}</td>
                            <td class="px-4 py-4">{{ $p->anggota->nama_lengkap }}</td>
                            <td class="px-4 py-4">{{ $p->tanggal_pinjam }}</td>
                            <td class="px-4 py-4 text-center">
                                <button onclick="openDetailModal('{{ $p->id }}')"
                                    class="text-blue-500 hover:bg-blue-50 p-2 rounded-lg transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                </button>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="bg-orange-400 text-white px-6 py-1.5 rounded-full text-xs font-medium shadow-sm">menunggu</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <button onclick="openRejectModal('{{ $p->id }}', '{{ $p->buku->judul_buku }}')"
                                        class="px-4 py-1.5 border border-gray-200 text-gray-400 rounded-full text-xs hover:bg-gray-50 transition">Tolak</button>
                                    <button onclick="openConfirmModal('{{ $p->id }}', '{{ $p->buku->judul_buku }}')"
                                        class="px-4 py-1.5 bg-gray-800 text-white rounded-full text-xs font-medium hover:shadow-lg transition">Konfirmasi</button>
                                </div>
                            </td>
                        </tr>


                        {{-- Modal Detail --}}
                        <div id="modal-detail-{{ $p->id }}"
                            class="fixed inset-0 z-[999] hidden items-center justify-center p-4 bg-gray-900/60 backdrop-blur-[6px] opacity-0 transition-all duration-300">
                            <!-- Konten Modal -->
                            <div
                                class="relative bg-white/90 backdrop-blur-md w-full max-w-5xl rounded-[3rem] p-10 md:p-14 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.2)] border border-white/50 transform scale-95 transition-all duration-300 overflow-hidden">
                                <!-- Aksen Dekoratif (Opsional - Membuat modal tidak kaku) -->
                                <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-100/50 rounded-full blur-3xl">
                                </div>
                                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-orange-100/50 rounded-full blur-3xl">
                                </div>
                                <!-- Header -->
                                <div class="flex justify-between items-start mb-10 relative z-10">
                                    <div>
                                        <h2 class="text-3xl  text-gray-800 tracking-tight">Detail
                                            Pengajuan</h2>
                                        <p class="text-sm text-gray-400 font-medium mt-1">ID Transaksi:
                                            #TRX-{{ $p->id }}</p>
                                    </div>
                                    <button onclick="closeDetailModal('{{ $p->id }}')"
                                        class="group bg-white/80 hover:bg-red-50 p-3 rounded-2xl transition-all duration-300 border border-gray-100 shadow-sm">
                                        <i
                                            class="ph-bold ph-x text-gray-400 group-hover:text-red-500 transition-colors"></i>
                                    </button>
                                </div>
                                <div class="flex flex-col md:flex-row gap-12 relative z-10">
                                    <!-- KOLOM KIRI: INFORMASI ANGGOTA -->
                                    <div class="flex-1 space-y-6">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div
                                                class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                                                <i class="ph-fill ph-user text-white text-[14px]"></i>
                                            </div>
                                            <h3 class="text-[14px] font-bold text-blue-600 uppercase tracking-[0.2em]">
                                                Informasi Anggota</h3>
                                        </div>
                                        <div class="grid grid-cols-1 gap-5">
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest group-hover:text-blue-500 transition-colors">NIS
                                                    / NIK</label>
                                                <div
                                                    class="bg-gray-50/80 border border-gray-100 p-4 rounded-2xl font-bold text-gray-700 shadow-sm group-hover:border-blue-200 transition-all">
                                                    {{ Auth::user()->Anggota->nomer_induk ?? '00909090' }}
                                                </div>
                                            </div>
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Nama
                                                    Lengkap</label>
                                                <div
                                                    class="bg-gray-50/80 border border-gray-100 p-4 rounded-2xl font-bold text-gray-700 shadow-sm">
                                                    {{ Auth::user()->username ?? 'User' }}
                                                </div>
                                            </div>
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Jenis
                                                    Kelamin</label>
                                                <div
                                                    class="bg-gray-50/80 border border-gray-100 p-4 rounded-2xl font-bold text-gray-700 shadow-sm">
                                                    {{ $p->Anggota->jenis_kelamin ?? '-' }}
                                                </div>
                                            </div>
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Alamat
                                                    Domisili</label>
                                                <div
                                                    class="bg-gray-50/80 border border-gray-100 p-4 rounded-[1.8rem] font-bold text-gray-700 shadow-sm min-h-[100px] leading-relaxed">
                                                    {{ $p->Anggota->alamat ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- KOLOM KANAN: DETAIL PENGAJUAN -->
                                    <div
                                        class="flex-1 space-y-6 p-1 bg-gray-50/30 rounded-[2.5rem] border border-gray-50 md:p-6 md:bg-transparent md:border-none">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div
                                                class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-200">
                                                <i class="ph-fill ph-book-open text-white text-[14px]"></i>
                                            </div>
                                            <h3 class="text-[14px] font-bold  text-orange-500 uppercase tracking-[0.2em]">
                                                Detail Peminjaman</h3>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Tgl
                                                    Pinjam</label>
                                                <div
                                                    class="bg-white border border-gray-100 p-4 rounded-2xl font-bold text-gray-700 shadow-sm text-sm flex items-center gap-2">
                                                    {{ $p->tanggal_pinjam }}
                                                </div>
                                            </div>
                                            @php
                                                $now = \Carbon\Carbon::now();
                                                $tanggal = $p->tanggal_pengembalian
                                                    ? \Carbon\Carbon::parse($p->tanggal_pengembalian)
                                                    : null;
                                            @endphp
                                            <div class="group">
                                                <label
                                                    class="text-[10px] font-bold uppercase ml-4 mb-1 block tracking-widest">
                                                    Jatuh Tempo
                                                </label>
                                                @if (!$tanggal)
                                                    {{-- Masih proses --}}
                                                    <div
                                                        class="bg-yellow-50 border border-yellow-200 p-4 rounded-2xl font-bold text-yellow-600 shadow-sm text-sm">
                                                        Proses...
                                                    </div>
                                                @elseif ($tanggal->isFuture())
                                                    {{-- Belum jatuh tempo --}}
                                                    <div
                                                        class="bg-green-50 border border-green-200 p-4 rounded-2xl font-bold text-green-600 shadow-sm text-sm">
                                                        {{ $tanggal->format('d M Y') }}
                                                    </div>
                                                @else
                                                    {{-- Sudah lewat --}}
                                                    <div
                                                        class="bg-red-50 border border-red-200 p-4 rounded-2xl font-bold text-red-600 shadow-sm text-sm">
                                                        {{ $tanggal->format('d M Y') }} (Terlambat)
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="group">
                                            <label
                                                class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Status
                                                Saat Ini</label>
                                            <div class="flex mt-2">
                                                @if ($p->status == 'dipinjam')
                                                    <span
                                                        class="bg-emerald-500 text-white px-6 py-2 rounded-xl text-[10px]  uppercase tracking-widest shadow-lg shadow-emerald-200 flex items-center gap-2">
                                                        {{ $p->status }}
                                                    </span>
                                                @else
                                                    <span
                                                        class="bg-orange-500 text-white px-6 py-2 rounded-xl text-[10px]  uppercase tracking-widest shadow-lg shadow-orange-200 flex items-center gap-2">
                                                        {{ $p->status }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <!-- Info Buku Card -->
                                        <div
                                            class="mt-8 p-6 bg-red-700 rounded-[2rem] text-white shadow-xl relative overflow-hidden group">
                                            <div class="absolute right-0 bottom-0 opacity-10 ">
                                                <i class="ph-bold ph-book-bookmark text-[120px]"></i>
                                            </div>
                                            <div class="relative z-10">
                                                <p
                                                    class=" font-bold text-white opacity-45 text-[14px] uppercase tracking-[0.3em] mb-3">
                                                    Informasi Buku</p>
                                                <h4 class="text-lg  leading-tight mb-4 line-clamp-1">
                                                    {{ $p->buku->judul_buku }}</h4>
                                                <div class="grid grid-cols-2 gap-y-4 text-[11px]">
                                                    <div>
                                                        <p class="text-white opacity-45 text-[12px] font-medium">
                                                            Kode Buku</p>
                                                        <p class="font-bold text-orange-400">
                                                            {{ $p->buku->kode_buku }}</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-white opacity-45 text-[12px] font-medium">
                                                            Penulis</p>
                                                        <p class="font-bold">{{ $p->buku->penulis }}</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-white opacity-45 text-[12px] font-medium">
                                                            Tahun Terbit</p>
                                                        <p class="font-bold">{{ $p->buku->tahun_terbit }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL KONFIRMASI JATUH TEMPO --}}
                        <div id="modal-confirm-date"
                            class="fixed inset-0 z-[1000] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-all duration-300">
                            <div
                                class="bg-white w-full max-w-md rounded-[2rem] p-8 shadow-2xl transform scale-95 transition-all duration-300">
                                <!-- Header -->
                                <div class="text-center mb-6">
                                    <div
                                        class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Konfirmasi Peminjaman</h3>
                                    <p id="confirm-book-title" class="text-sm text-gray-500 mt-1 italic"></p>
                                </div>
                                <!-- Form -->
                                <form id="form-konfirmasi" action="" method="POST">
                                    @csrf
                                    <input type="hidden" name="peminjaman_id" id="peminjaman_id_input">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="text-xs font-bold text-gray-400 uppercase ml-1">Tanggal Jatuh
                                                Tempo</label>
                                            <input type="date" name="tanggal_pengembalian" required
                                                class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                                            <p class="text-[10px] text-gray-400 mt-2 px-1">* Tentukan kapan buku ini harus
                                                dikembalikan oleh peminjam.</p>
                                        </div>
                                    </div>
                                    <!-- Action Buttons -->
                                    <div class="grid grid-cols-2 gap-3 mt-8">
                                        <button type="button" onclick="closeConfirmModal()"
                                            class="px-4 py-3 bg-gray-100 text-gray-600 rounded-xl font-semibold hover:bg-gray-200 transition">
                                            Batal
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition">
                                            Setujui Pinjaman
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- MODAL TOLAK PEMINJAMAN --}}
                        <div id="modal-reject"
                            class="fixed inset-0 z-[1000] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-all duration-300">
                            <div
                                class="bg-white w-full max-w-md rounded-[2rem] p-8 shadow-2xl transform scale-95 transition-all duration-300 relative overflow-hidden">
                                <!-- Dekorasi Latar Belakang -->
                                <div class="absolute -top-10 -left-10 w-32 h-32 bg-rose-50 rounded-full blur-3xl"></div>
                                <!-- Header -->
                                <div class="text-center mb-6 relative z-10">
                                    <div
                                        class="w-16 h-16 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-4 rotate-12 shadow-lg shadow-rose-100">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Tolak Peminjaman</h3>
                                    <p id="reject-book-title" class="text-sm text-gray-500 mt-1 italic"></p>
                                </div>
                                <!-- Form -->
                                <form id="form-reject" action="" method="POST" class="relative z-10">
                                    @csrf
                                    @method('DELETE') {{-- Gunakan method DELETE atau POST sesuai route Anda --}}
                                    <div class="space-y-4">
                                        <div>
                                            <label
                                                class="text-[10px] font-bold text-gray-400 uppercase ml-1 tracking-widest">Alasan
                                                Penolakan</label>
                                            <textarea name="alasan_penolakan" required rows="4"
                                                placeholder="Contoh: Stok buku sedang kosong atau masa keanggotaan habis..."
                                                class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all resize-none text-sm text-gray-600"></textarea>
                                        </div>
                                    </div>
                                    <!-- Action Buttons -->
                                    <div class="grid grid-cols-2 gap-3 mt-8">
                                        <button type="button" onclick="closeRejectModal()"
                                            class="px-4 py-3 bg-gray-100 text-gray-500 rounded-xl font-bold hover:bg-gray-200 transition text-sm">
                                            Kembali
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-3 bg-rose-600 text-white rounded-xl font-bold hover:bg-rose-700 shadow-lg shadow-rose-200 transition text-sm">
                                            Konfirmasi Tolak
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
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

    <script>
        //modal detail pengajuan
        function openDetailModal(id) {
            const modal = document.getElementById('modal-detail-' + id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                modal.classList.add('opacity-100');
                modal.querySelector('div').classList.remove('scale-90');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        function closeDetailModal(id) {
            const modal = document.getElementById('modal-detail-' + id);
            modal.classList.remove('opacity-100');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-90');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Tutup modal jika user klik area luar (background hitam)
        window.addEventListener('click', function(event) {
            if (event.target.id.startsWith('modal-detail-')) {
                const id = event.target.id.split('-')[2];
                closeDetailModal(id);
            }
        });

        function openConfirmModal(id, judul) {
            const modal = document.getElementById('modal-confirm-date');
            const titleDisp = document.getElementById('confirm-book-title');
            const idInput = document.getElementById('peminjaman_id_input');
            const form = document.getElementById('form-konfirmasi');

            // Isi data ke modal
            titleDisp.innerText = judul;
            idInput.value = id;

            // Set Action URL (Sesuaikan dengan route Laravel kamu)
            form.action = `/pengajuan-konfirmasi`;

            // Tampilkan Modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.add('opacity-100');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }
        //modal konfirmasi
        function closeConfirmModal() {
            const modal = document.getElementById('modal-confirm-date');
            modal.classList.remove('opacity-100');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Tambahkan pencegahan tutup modal saat klik area form (opsional)
        document.querySelector('#modal-confirm-date div').addEventListener('click', (e) => {
            e.stopPropagation();
        });

        //Modal Tolak
        function openRejectModal(id, judul) {
            const modal = document.getElementById('modal-reject');
            const titleDisp = document.getElementById('reject-book-title');
            const form = document.getElementById('form-reject');

            // Isi data ke modal
            titleDisp.innerText = judul;

            // Set Action URL (Sesuaikan dengan route di web.php Anda)
            form.action = `/admin/peminjaman/tolak/${id}`;

            // Animasi Tampil
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.add('opacity-100');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        function closeRejectModal() {
            const modal = document.getElementById('modal-reject');
            modal.classList.remove('opacity-100');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Menutup modal jika area gelap di klik
        document.getElementById('modal-reject').addEventListener('click', function(e) {
            if (e.target === this) closeRejectModal();
        });

        //modal allert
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
    </script>
@endsection
