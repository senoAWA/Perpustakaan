@extends('layout.index')
@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .animate-bounce-short {
            animation: bounce 1s ease-in-out 1;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }
    </style>



    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Data Buku</h2>
                <p class="text-slate-500 mt-1">Kelola katalog perpustakaan Anda dengan cepat dan efisien.</p>
            </div>

            <div class="grid gap-4 justify-end">
                <div class="flex gap-3">
                    <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                        class="ml-60 inline-flex items-center justify-center w-48 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Buku Baru
                    </button>
                    <button onclick="toggleModal('modal-pengaturan')"
                        class="flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition duration-200 shadow-md">
                        <i class="ph ph-pencil-line text-xl"></i>
                        <span class="font-medium">Pengaturan Buku</span>
                    </button>
                </div>
                <form action="/buku" method="GET" class="flex w-full md:w-auto gap-2 justify-end">
                    <div class="relative group">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul atau penulis..."
                            class="border-2 border-gray-100 bg-white rounded-xl px-5 py-2.5 w-full md:w-80 outline-none focus:border-red-700 focus:ring-4 focus:ring-orange-100 transition-all duration-300 shadow-sm">
                    </div>
                    <button type="submit"
                        class="bg-red-700 hover:bg-red-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-orange-200 transition-all active:scale-95">
                        <i class="ph ph-magnifying-glass mr-1"></i> Cari
                    </button>
                </form>
            </div>
        </div>

        <div id="modal-pengaturan"
            class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all scale-100">
                <div class="flex items-center justify-between p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-amber-100 text-amber-600 rounded-lg">
                            <i class="ph ph-gear-six text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">Pengaturan Sistem</h3>
                    </div>
                    <button onclick="toggleModal('modal-pengaturan')"
                        class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class="ph ph-x text-2xl font-bold"></i>
                    </button>
                </div>

                <form action="/update-pengaturan/{{ $pengaturan->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Maksimal Buku Dipinjam
                            </label>
                            <div class="relative group">
                                <span
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-medium border-r pr-2 group-focus-within:text-amber-500 group-focus-within:border-amber-500 transition-colors">
                                    Qty
                                </span>
                                <input type="number" name="max_pinjam" value="{{ $pengaturan->max_pinjam }}"
                                    class="w-full pl-14 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"
                                    placeholder="0" required>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1 italic">* Batas maksimal buku yang boleh dipinjam satu
                                member.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Maksimal Tanggal Pinjam
                            </label>
                            <div class="relative group">
                                <span
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-medium border-r pr-2 group-focus-within:text-amber-500 group-focus-within:border-amber-500 transition-colors">
                                    Hari
                                </span>
                                <input type="number" name="max_tanggal_pinjam"
                                    value="{{ $pengaturan->max_tanggal_pinjam }}"
                                    class="w-full pl-14 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"
                                    placeholder="0" required>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1 italic">* Batas maksimal tanggal pinjam buku.</p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 p-6 bg-slate-50 rounded-b-2xl">
                        <button type="button" onclick="toggleModal('modal-pengaturan')"
                            class="px-5 py-2.5 text-slate-600 hover:bg-slate-200 rounded-xl font-bold transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-bold shadow-lg shadow-orange-200 transform active:scale-95 transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @if (session('success'))
            <div
                class="mb-8 flex items-center p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shadow-sm animate-bounce-short">
                <div class="flex-shrink-0 bg-emerald-500 p-2 rounded-lg text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3 text-emerald-800 font-semibold text-sm">{{ session('success') }}</div>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Cover</th>
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Kode</th>
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Info Buku</th>
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Sinopsis</th>
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 text-center">
                            Stok</th>
                        <th
                            class="px-6 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 text-right">
                            Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($buku as $b)
                        <tr class="hover:bg-blue-50/30 transition-all group">
                            <td class="px-6 py-4">
                                <div
                                    class="w-16 h-20 rounded-lg overflow-hidden shadow-sm border border-slate-200 bg-slate-100 flex items-center justify-center">
                                    @if ($b->cover_image)
                                        <img src="{{ asset('storage/' . $b->cover_image) }}"
                                            alt="Cover {{ $b->judul_buku }}"
                                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg font-mono text-sm font-bold border border-slate-200">
                                    {{ $b->kode_buku }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div
                                    class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors uppercase tracking-tight">
                                    {{ $b->judul_buku }}
                                </div>
                                <div class="text-xs text-slate-400 font-medium">
                                    Oleh: {{ $b->penulis }}
                                    ({{ \Carbon\Carbon::parse($b->tahun_terbit)->format('Y') }})
                                </div>
                            </td>

                            <td class="px-6 py-4 max-w-xs">
                                <p class="text-sm text-slate-500 line-clamp-2 leading-relaxed italic">
                                    "{{ $b->sinopsis ?? 'Tidak ada sinopsis.' }}"
                                </p>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span
                                        class="text-lg font-bold {{ $b->stock_buku < 5 ? 'text-rose-500' : 'text-slate-700' }}">
                                        {{ $b->stock_buku }}
                                    </span>
                                    <span
                                        class="text-[10px] uppercase font-bold tracking-tighter text-slate-400">Eksmplr</span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="/buku/{{ $b->id }}/edit"
                                        class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 hover:text-amber-700 transition-colors shadow-sm border border-amber-100"
                                        title="Edit Buku">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>

                                    <button data-modal-target="delete-modal-{{ $b->id }}"
                                        data-modal-toggle="delete-modal-{{ $b->id }}"
                                        class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 hover:text-rose-700 transition-colors shadow-sm border border-rose-100"
                                        title="Hapus Buku">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </div>

                                <div id="delete-modal-{{ $b->id }}" tabindex="-1"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative p-4 w-full max-w-md max-h-full">
                                        <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-100">
                                            <div class="p-4 md:p-5 text-center">
                                                <div
                                                    class="mx-auto mb-4 text-rose-500 w-12 h-12 bg-rose-50 rounded-full flex items-center justify-center">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <h3 class="mb-5 text-lg font-bold text-slate-800">Hapus Buku Ini?
                                                </h3>
                                                <p class="mb-6 text-sm text-slate-500">Anda akan menghapus buku
                                                    <span class="font-bold text-slate-700">"{{ $b->judul_buku }}"</span>.
                                                    Tindakan ini tidak dapat dibatalkan.
                                                </p>

                                                <form action="/buku/{{ $b->id }}/delete" method="POST"
                                                    class="flex items-center justify-center gap-3">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button type="submit"
                                                        class="text-white bg-rose-600 hover:bg-rose-700 focus:ring-4 focus:outline-none focus:ring-rose-300 font-bold rounded-xl text-sm inline-flex items-center px-5 py-2.5 text-center transition-all">
                                                        Ya, Hapus Sekarang
                                                    </button>
                                                    <button data-modal-hide="delete-modal-{{ $b->id }}"
                                                        type="button"
                                                        class="py-2.5 px-5 text-sm font-bold text-slate-500 focus:outline-none bg-slate-100 rounded-xl border border-slate-200 hover:bg-slate-200 hover:text-slate-900 transition-all">
                                                        Batal
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-xl font-bold text-slate-800">Registrasi Buku Baru</h3>
                    <button type="button"
                        class="text-slate-400 hover:bg-slate-200 hover:text-slate-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors"
                        data-modal-hide="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>

                <form action="/buku/store" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <div class="grid gap-5 grid-cols-2">
                        <div class="col-span-2 sm:col-span-1">
                            <label for="kode_buku" class="block mb-2 text-sm font-bold text-slate-700">Kode Buku</label>
                            <input type="text" name="kode_buku" id="kode_buku" value="{{ old('kode_buku') }}"
                                class="bg-slate-50 border @error('kode_buku') border-red-500 @else border-slate-200 @enderror text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5"
                                placeholder="Contoh: BK001" required>
                            @error('kode_buku')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="tahun_terbit" class="block mb-2 text-sm font-bold text-slate-700">Tahun
                                Terbit</label>
                            <input type="date" name="tahun_terbit" id="tahun_terbit"
                                value="{{ old('tahun_terbit') }}"
                                class="bg-slate-50 border @error('tahun_terbit') border-red-500 @else border-slate-200 @enderror text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5"
                                required>
                            @error('tahun_terbit')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label for="judul_buku" class="block mb-2 text-sm font-bold text-slate-700">Judul
                                Lengkap</label>
                            <input type="text" name="judul_buku" id="judul_buku" value="{{ old('judul_buku') }}"
                                class="bg-slate-50 border @error('judul_buku') border-red-500 @else border-slate-200 @enderror text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5"
                                placeholder="Masukkan judul buku" required>
                            @error('judul_buku')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="penulis" class="block mb-2 text-sm font-bold text-slate-700">Nama Penulis</label>
                            <input type="text" name="penulis" id="penulis" value="{{ old('penulis') }}"
                                class="bg-slate-50 border @error('penulis') border-red-500 @else border-slate-200 @enderror text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5"
                                placeholder="Nama pengarang" required>
                            @error('penulis')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="stock_buku" class="block mb-2 text-sm font-bold text-slate-700">Jumlah
                                Stok</label>
                            <input type="number" name="stock_buku" id="stock_buku" value="{{ old('stock_buku', 0) }}"
                                class="bg-slate-50 border @error('stock_buku') border-red-500 @else border-slate-200 @enderror text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5"
                                required>
                            @error('stock_buku')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label for="cover_image" class="block mb-2 text-sm font-bold text-slate-700">Cover Buku
                                (Opsional)</label>
                            <input type="file" name="cover_image" id="cover_image"
                                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            @error('cover_image')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label for="sinopsis" class="block mb-2 text-sm font-bold text-slate-700">Sinopsis
                                Ringkas</label>
                            <textarea id="sinopsis" name="sinopsis" rows="3"
                                class="block p-2.5 w-full text-sm text-slate-900 bg-slate-50 rounded-xl border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Tuliskan deskripsi singkat buku...">{{ old('sinopsis') }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
                        <button type="submit"
                            class="flex-1 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-bold rounded-xl text-sm px-5 py-3 text-center transition-all shadow-lg shadow-indigo-100">
                            Simpan Data Buku
                        </button>
                        <button data-modal-hide="crud-modal" type="button"
                            class="px-5 py-3 text-sm font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        /**
         * Fungsi untuk membuka/tutup modal secara manual
         * @param {string} modalId - ID elemen modal
         */
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                // Cek jika modal sedang tersembunyi
                if (modal.classList.contains('hidden')) {
                    modal.classList.remove('hidden');
                    // Tambahkan sedikit delay agar animasi transisi terlihat (opsional)
                    setTimeout(() => {
                        modal.style.opacity = '1';
                    }, 10);
                } else {
                    modal.style.opacity = '0';
                    // Tunggu animasi selesai sebelum menambahkan class hidden
                    setTimeout(() => {
                        modal.classList.add('hidden');
                    }, 200);
                }
            }
        }

        // Menutup modal saat pengguna mengklik area di luar kotak modal (overlay)
        window.addEventListener('click', function(event) {
            const modalPengaturan = document.getElementById('modal-pengaturan');
            if (event.target === modalPengaturan) {
                toggleModal('modal-pengaturan');
            }
        });

        // Menutup modal dengan tombol 'Escape' pada keyboard
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                const modal = document.getElementById('modal-pengaturan');
                if (!modal.classList.contains('hidden')) {
                    toggleModal('modal-pengaturan');
                }
            }
        });
    </script>
@endsection
