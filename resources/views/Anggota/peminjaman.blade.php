@extends('layout.index')

@section('title', 'Riwayat Peminjaman')
@section('page_title', 'Riwayat Peminjaman')

@section('content')
    <div class="space-y-12 p-2">

        {{-- SECTION AKTIF (PENGAJUAN) --}}
        <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
            <h2 class="text-xl  text-gray-800 mb-5 ml-4 flex items-center gap-2">
                <i class="ph-fill ph-clock-clockwise text-orange-500 text-2xl"></i>
                Aktif
            </h2>
            <div class="bg-white rounded-[2.5rem] shadow-sm overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-gray-400 text-[11px] uppercase tracking-[0.15em] border-b border-gray-50 text-center">
                                <th class="px-8 py-6 font-bold text-left">Kode Buku</th>
                                <th class="px-8 py-6 font-bold text-left">Judul Buku</th>
                                <th class="px-8 py-6 font-bold">Tanggal Pinjam</th>
                                <th class="px-8 py-6 font-bold">Jatuh Tempo</th>
                                <th class="px-4 py-6 font-bold">Detail</th>
                                <th class="px-6 py-6 font-bold">Status Peminjaman</th>
                                <th class="px-6 py-6 font-bold">Status Pengembalian</th>
                                <th class="px-6 py-6 font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-medium">
                            @foreach ($pengajuan as $p)
                                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition duration-300 text-center">
                                    <td class="px-8 py-5 text-left text-gray-400 font-mono tracking-tighter">
                                        {{ $p->buku->kode_buku }}</td>
                                    <td class="px-8 py-5 text-left font-bold text-gray-800 leading-tight">
                                        {{ $p->buku->judul_buku }}</td>
                                    <td class="px-8 py-5">{{ $p->tanggal_pinjam }}</td>

                                    <td class="px-8 py-5">
                                        {{ $p->tanggal_pengembalian ?? 'Menunggu...' }}
                                    </td>

                                    <td class="px-4 py-5">
                                        <button onclick="openDetailModal('{{ $p->id }}')"
                                            class="text-blue-600 hover:text-blue-800 transition transform active:scale-90 inline-block">
                                            <i class="ph-bold ph-arrow-square-out text-2xl"></i>
                                        </button>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if ($p->status == 'dipinjam')
                                            <span
                                                class="bg-emerald-100 text-emerald-600 px-4 py-1.5 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                {{ $p->status }}
                                            </span>
                                        @elseif ($p->status == 'pending')
                                            <span
                                                class="bg-yellow-100 text-yellow-600 px-4 py-1.5 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                {{ $p->status }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @if ($p->status == 'pending')
                                            <span
                                                class="bg-yellow-100 text-yellow-600 py-1.5 px-2 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                Pending
                                            </span>
                                        @elseif ($p->status == 'menunggu_konfirmasi')
                                            <span
                                                class="bg-blue-100 text-blue-600 py-1.5 px-2 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                Menunggu Konfirmasi
                                            </span>
                                        @elseif ($p->status == 'menunggu_pembayaran')
                                            <span
                                                class="bg-purple-100 text-purple-600 py-1.5 px-2 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                Menunggu Pembayaran
                                            </span>
                                        @else
                                            <span
                                                class="bg-gray-100 text-gray-400 py-1.5 px-2 rounded-full text-[10px]  uppercase tracking-wider shadow-sm">
                                                -
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @if ($p->status == 'pending')
                                            <button disabled
                                                class="bg-gray-100 text-gray-400 px-6 py-2 rounded-xl text-[11px]  uppercase cursor-not-allowed border border-gray-200">
                                                Proses...
                                            </button>
                                        @elseif ($p->status == 'dipinjam')
                                            {{-- Sesuaikan dengan fungsi pengembalianmu --}}
                                            <button onclick="openModal({{ $p->id }})"
                                                class="bg-[#000080] text-white px-6 py-2 rounded-xl text-[11px]  uppercase hover:bg-blue-900 transition shadow-md">
                                                Kembalikan
                                            </button>
                                        @else
                                            <button disabled
                                                class="bg-gray-100 text-gray-400 px-6 py-2 rounded-xl text-[11px]  uppercase cursor-not-allowed border border-gray-200">
                                                -
                                            </button>
                                        @endif
                                    </td>
                                </tr>


                                {{-- Modal Konfirmasi Pengembalian --}}
                                <div id="returnModal"
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
                                    <!-- Modal Content -->
                                    <div
                                        class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 transform transition-all">
                                        <!-- Icon & Title -->
                                        <div class="text-center">
                                            <div
                                                class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-50 mb-4">
                                                <i class="ph ph-check text-2xl font-bold"></i>
                                                </svg>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Pengembalian</h3>
                                            <p class="text-sm text-gray-500">
                                                Apakah Anda yakin ingin mengembalikan buku ini sekarang? Pastikan kondisi
                                                buku dalam keadaan baik.
                                            </p>
                                        </div>
                                        <!-- Action Buttons -->
                                        <form id="returnForm" method="POST" action="/pengembalian">
                                            @csrf
                                            <!-- Input hidden untuk menampung ID -->
                                            <input type="hidden" name="peminjaman_id" id="modalItemId">
                                            <div class="flex flex-col gap-3">
                                                <button type="submit"
                                                    class="w-full bg-[#000080] text-white py-3 rounded-xl font-semibold uppercase text-[12px] tracking-wider hover:bg-blue-900 transition-colors shadow-lg">
                                                    Ya, Kembalikan Buku
                                                </button>

                                                <button onclick="closeModal()" type="button"
                                                    class="w-full bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold uppercase text-[12px] tracking-wider hover:bg-gray-200 transition-colors">
                                                    Batalkan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>


                                {{-- Modal Detail --}}
                                <div id="modal-detail-{{ $p->id }}"
                                    class="fixed inset-0 z-[999] hidden items-center justify-center p-4 bg-gray-900/60 backdrop-blur-[6px] opacity-0 transition-all duration-300">

                                    <!-- Konten Modal -->
                                    <div
                                        class="relative bg-white/90 backdrop-blur-md w-full max-w-5xl rounded-[3rem] p-10 md:p-14 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.2)] border border-white/50 transform scale-95 transition-all duration-300 overflow-hidden">

                                        <!-- Aksen Dekoratif (Opsional - Membuat modal tidak kaku) -->
                                        <div
                                            class="absolute -top-24 -right-24 w-48 h-48 bg-blue-100/50 rounded-full blur-3xl">
                                        </div>
                                        <div
                                            class="absolute -bottom-24 -left-24 w-48 h-48 bg-orange-100/50 rounded-full blur-3xl">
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
                                                    <h3
                                                        class="text-[14px] font-bold text-blue-600 uppercase tracking-[0.2em]">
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
                                                            {{ Auth::user()->Anggota->jenis_kelamin ?? '-' }}
                                                        </div>
                                                    </div>

                                                    <div class="group">
                                                        <label
                                                            class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block tracking-widest">Alamat
                                                            Domisili</label>
                                                        <div
                                                            class="bg-gray-50/80 border border-gray-100 p-4 rounded-[1.8rem] font-bold text-gray-700 shadow-sm min-h-[100px] leading-relaxed">
                                                            {{ Auth::user()->Anggota->alamat ?? '-' }}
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
                                                    <h3
                                                        class="text-[14px] font-bold  text-orange-500 uppercase tracking-[0.2em]">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SECTION DIKEMBALIKAN (PENGEMBALIAN) --}}
        <div class="animate-in fade-in slide-in-from-bottom-4 duration-700 pt-4">
            <h2 class="text-xl  text-gray-800 mb-5 ml-4 flex items-center gap-2">
                <i class="ph-fill ph-check-circle text-emerald-500 text-2xl"></i>
                Dikembalikan
            </h2>
            <div class="bg-white rounded-[2.5rem] shadow-sm overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-gray-400 text-[11px] uppercase tracking-[0.15em] border-b border-gray-50 text-center">
                                <th class="px-8 py-6 font-bold text-left">Kode Buku</th>
                                <th class="px-8 py-6 font-bold text-left">Judul Buku</th>
                                <th class="px-8 py-6 font-bold">Tanggal Pinjam</th>
                                <th class="px-8 py-6 font-bold">Tanggal Kembali</th>
                                <th class="px-4 py-6 font-bold">Detail</th>
                                <th class="px-6 py-6 font-bold">Status Buku</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-medium">
                            @foreach ($pengembalian as $kembali)
                                <tr
                                    class="border-b border-gray-50 hover:bg-gray-50/50 transition duration-300 text-center">
                                    <td class="px-8 py-5 text-left text-gray-400 font-mono tracking-tighter">
                                        {{ $kembali->peminjaman->buku->kode_buku }}</td>
                                    <td class="px-8 py-5 text-left font-bold text-gray-800 leading-tight">
                                        {{ $kembali->peminjaman->buku->judul_buku }}</td>
                                    <td class="px-8 py-5">{{ $kembali->peminjaman->tanggal_pinjam }}</td>
                                    @if ($kembali->peminjaman->tanggal_pengembalian == $kembali->tanggal_kembali)
                                        {{-- Belum jatuh tempo --}}
                                        <td class="px-8 py-5 font-bold text-emerald-600">
                                            {{ $kembali->peminjaman->tanggal_pengembalian }}
                                        </td>
                                    @else
                                        {{-- Sudah lewat --}}
                                        <td class="px-8 py-5 font-bold text-red-600">
                                            {{ $kembali->peminjaman->tanggal_pengembalian }}
                                        </td>
                                    @endif
                                    <td class="px-4 py-5 text-center">
                                        <a href=""
                                            class="text-blue-600 hover:text-blue-800 transition transform active:scale-90 inline-block">
                                            <i class="ph-bold ph-arrow-square-out text-2xl"></i>
                                        </a>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <span
                                            class="bg-emerald-100 text-emerald-600 px-5 py-1.5 rounded-full text-[10px]  uppercase tracking-wider">dikembalikan</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>




    </div>

    <script>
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

        //Modal Konfirmasi
        function openModal(id) {
            // 1. Masukkan ID ke dalam input hidden di modal
            document.getElementById('modalItemId').value = id;

            // 2. Jika Anda ingin mengubah action URL form secara dinamis (opsional):
            // document.getElementById('returnForm').action = '/buku/kembalikan/' + id;

            // 3. Tampilkan modal
            const modal = document.getElementById('returnModal');
            modal.classList.remove('hidden');
        }

        function closeModal() {
            const modal = document.getElementById('returnModal');
            modal.classList.add('hidden');
        }

        // Menutup modal jika user klik di luar area modal (overlay)
        window.onclick = function(event) {
            const modal = document.getElementById('returnModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
@endsection
