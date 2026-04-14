@extends('layout.index')

@section('title', 'Detail Koleksi Buku')
@section('page_title', 'Informasi Detail Buku')

@section('content')
    <div class="space-y-10">
        {{-- Container Utama per Buku --}}
        <div class="bg-[#E5E5E5] w-full rounded-[2.5rem] p-8 md:p-12 shadow-sm mb-10">
            <div class="flex flex-col md:flex-row gap-12">

                {{-- Sisi Kiri: Cover & Stock --}}
                <div class="flex flex-col items-center w-full md:w-1/4">
                    <div class="bg-white p-4 rounded-[2rem] shadow-md w-full overflow-hidden">
                        <img src="{{ asset('storage/' . $buku->cover_image) }}"
                            class="w-full aspect-[3/4] object-cover rounded-2xl shadow-inner"
                            alt="Cover {{ $buku->judul_buku }}">
                    </div>

                    {{-- Badge Stok Buku --}}
                    <div class="mt-6 w-full px-2">
                        <div @class([
                            'flex items-center justify-center gap-2 py-3 rounded-2xl font-bold shadow-sm border-2',
                            'bg-emerald-50 border-emerald-200 text-emerald-700' =>
                                $buku->stock_buku > 0,
                            'bg-red-50 border-red-200 text-red-700' => $buku->stock_buku <= 0,
                        ])>
                            <i class="ph-fill ph-stack text-xl"></i>
                            <span>Stok: {{ $buku->stock_buku }} Buku</span>
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Form Detail & Sinopsis --}}
                <div class="flex-1 flex flex-col justify-between">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                        {{-- Judul --}}
                        <div class="space-y-2">
                            <label class="text-xl font-bold text-gray-900 ml-2">Judul:</label>
                            <div class="bg-[#D1D5DB] p-4 rounded-2xl text-lg font-semibold text-gray-800 shadow-sm">
                                {{ $buku->judul_buku }}
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xl font-bold text-gray-900 ml-2">Tersedia:</label>
                            <div
                                class="bg-[#D1D5DB] p-4 rounded-2xl text-lg font-semibold text-gray-800 shadow-sm flex items-center gap-2">
                                <i class="ph-bold ph-archive text-blue-800"></i>
                                {{ $buku->stock_buku }} Buku
                            </div>
                        </div>

                        {{-- Pengarang --}}
                        <div class="space-y-2">
                            <label class="text-xl font-bold text-gray-900 ml-2">Pengarang:</label>
                            <div class="bg-[#D1D5DB] p-4 rounded-2xl text-lg font-semibold text-gray-800 shadow-sm">
                                {{ $buku->penulis }}
                            </div>
                        </div>

                        {{-- Tahun Terbit --}}
                        <div class="space-y-2">
                            <label class="text-xl font-bold text-gray-900 ml-2">Tahun Terbit:</label>
                            <div class="bg-[#D1D5DB] p-4 rounded-2xl text-lg font-semibold text-gray-800 shadow-sm">
                                {{ $buku->tahun_terbit }}
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Sinopsis --}}
                    <div class="mt-8 space-y-2">
                        <label class="text-xl font-bold text-gray-900 ml-2">Sinopsis:</label>
                        <div
                            class="bg-[#D1D5DB] p-6 rounded-[2rem] text-gray-800 leading-relaxed shadow-inner text-sm md:text-base italic">
                            {{ $buku->sinopsis ?? 'Sinopsis belum tersedia untuk buku ini. Silahkan hubungi pustakawan untuk informasi lebih lanjut mengenai konten buku.' }}
                        </div>
                    </div>

                    {{-- Tombol Navigasi --}}
                    <div class="flex justify-end gap-6 mt-10">
                        <button onclick="window.location.href='/daftar-buku'"
                            class="bg-[#B22222] hover:bg-red-800 text-white px-12 py-3 rounded-2xl font-bold text-xl transition-all active:scale-95 shadow-lg">
                            Kembali
                        </button>
                        @if ($buku->stock_buku > 0)
                            @if (Auth::user()->Anggota && Auth::user()->Anggota->peminjaman->contains('status', 'menunggu_pembayaran'))
                                <div class="relative group inline-block">
                                    <button disabled
                                        class="bg-gray-400 cursor-not-allowed text-white px-12 py-3 rounded-2xl font-bold text-xl shadow-lg">
                                        Pinjam
                                    </button>
                                    <div
                                        class="absolute bottom-full mb-2 hidden group-hover:block 
                                        bg-black text-white text-sm px-3 py-2 rounded-lg shadow-lg">
                                        Harap bayar denda terlebih dahulu
                                    </div>
                                </div>
                            @else
                                <button onclick="openModal('{{ $buku->id }}')"
                                    class="bg-[#000080] hover:bg-blue-900 text-white px-12 py-3 rounded-2xl font-bold text-xl transition-all active:scale-95 shadow-lg">
                                    Pinjam
                                </button>
                            @endif
                        @else
                            <button disabled
                                class="bg-gray-400 cursor-not-allowed text-white px-12 py-3 rounded-2xl font-bold text-xl shadow-lg">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

<div id="modal-{{ $buku->id }}"
    class="fixed inset-0 z-[999] hidden items-center justify-center p-6 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300">

    <div
        class="relative bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl text-center transform scale-90 transition-transform duration-300">

        <div
            class="mx-auto w-16 h-16 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>

        <h2 class="text-xl font-black text-gray-800 mb-2">Konfirmasi Pinjam</h2>
        <p class="text-sm text-gray-500 mb-6 leading-relaxed">
            Silahkan tentukan tanggal peminjaman untuk buku <br>
            <span class="font-bold text-gray-800">"{{ $buku->judul_buku }}"</span>
        </p>

        <form action="/ajukan-pinjaman" method="POST" class="text-left space-y-4 mb-8">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1 ml-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm"
                    value="{{ date('Y-m-d') }}" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1 ml-1">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_pengembalian" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm"
                    >
                <p class="text-[10px] text-gray-400 mt-1 ml-1">*Pilih tanggal kapan buku akan dikembalikan</p>
            </div>

            <div class="flex flex-col gap-2 pt-2">
                <button type="submit"
                    class="w-full bg-[#000080] hover:bg-blue-900 text-white py-3.5 rounded-2xl font-bold shadow-md transition-all">
                    Ya, Pinjam Sekarang
                </button>
                
                <button type="button" onclick="closeModal('{{ $buku->id }}')"
                    class="w-full py-3 text-gray-400 font-semibold hover:text-gray-600 transition">
                    Batal
                </button>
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
    {{-- Script JS Biasa --}}
    <script>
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

        function openModal(id) {
            const modal = document.getElementById('modal-' + id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Animasi masuk (sedikit delay agar transisi kelihatan)
            setTimeout(() => {
                modal.classList.add('opacity-100');
                modal.querySelector('div').classList.remove('scale-90');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById('modal-' + id);
            modal.classList.remove('opacity-100');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-90');

            // Sembunyikan setelah animasi selesai
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Menutup modal jika klik di area luar kartu
        window.onclick = function(event) {
            if (event.target.id.startsWith('modal-')) {
                const id = event.target.id.split('-')[1];
                closeModal(id);
            }
        }
    </script>
@endsection
