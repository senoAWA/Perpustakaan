@extends('layout.index')
@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    

    <div class="p-4 sm:ml-64">
        <div class="min-h-screen bg-[#f3f4f9] p-6 lg:p-12">
            <div class="max-w-3xl mx-auto">
                
                <a href="/buku" class="inline-flex items-center text-sm font-semibold text-violet-600 hover:text-violet-700 mb-6 transition-colors group">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Data Buku
                </a>

                <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Informasi Buku</h2>
                        <p class="text-slate-500 mt-1">Perbarui detail buku <span class="text-indigo-600 font-semibold">#{{ $buku->kode_buku }}</span></p>
                    </div>

                    <form action="/buku/{{ $buku->id }}/update" method="POST" enctype="multipart/form-data" class="p-8">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid gap-6 grid-cols-2">
                            <div class="col-span-2 flex flex-col md:flex-row gap-6 items-start bg-slate-50 p-6 rounded-2xl border border-dashed border-slate-200">
                                <div class="flex-shrink-0">
                                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Cover Saat Ini</p>
                                    <div class="w-32 h-40 rounded-xl overflow-hidden shadow-md border-2 border-white bg-white flex items-center justify-center">
                                        @if($buku->cover_image)
                                            <img src="{{ asset('storage/' . $buku->cover_image) }}" id="preview" class="w-full h-full object-cover">
                                        @else
                                            <div id="placeholder" class="text-slate-300 text-center p-2">
                                                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="text-[10px] mt-1 font-bold">NO COVER</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 w-full">
                                    <label for="cover_image" class="block mb-2 text-sm font-bold text-slate-700">Ganti Cover Buku</label>
                                    <input type="file" name="cover_image" id="cover_image" onchange="previewImage(this)"
                                        class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer transition-all">
                                    <p class="mt-2 text-xs text-slate-400 font-medium italic">*Format: JPG, PNG, WEBP (Maks. 2MB)</p>
                                </div>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <label class="block mb-2 text-sm font-bold text-slate-700">Kode Buku</label>
                                <input type="text" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}"
                                    class="bg-slate-100 border border-slate-200 text-slate-500 text-sm rounded-xl block w-full p-3 font-mono font-bold cursor-not-allowed" readonly>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <label for="tahun_terbit" class="block mb-2 text-sm font-bold text-slate-700">Tahun Terbit</label>
                                <input type="date" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                    class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3" required>
                            </div>

                            <div class="col-span-2">
                                <label for="judul_buku" class="block mb-2 text-sm font-bold text-slate-700">Judul Lengkap</label>
                                <input type="text" name="judul_buku" id="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}"
                                    class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3" required>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <label for="penulis" class="block mb-2 text-sm font-bold text-slate-700">Nama Penulis</label>
                                <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $buku->penulis) }}"
                                    class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3" required>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <label for="stock_buku" class="block mb-2 text-sm font-bold text-slate-700">Jumlah Stok</label>
                                <input type="number" name="stock_buku" id="stock_buku" value="{{ old('stock_buku', $buku->stock_buku) }}"
                                    class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3" required>
                            </div>

                            <div class="col-span-2">
                                <label for="sinopsis" class="block mb-2 text-sm font-bold text-slate-700">Sinopsis Ringkas</label>
                                <textarea id="sinopsis" name="sinopsis" rows="4"
                                    class="block p-3 w-full text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Tuliskan deskripsi singkat buku...">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-10">
                            <button type="submit"
                                class="flex-1 text-white bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-200 font-bold rounded-xl text-sm px-6 py-4 text-center transition-all shadow-lg shadow-indigo-100">
                                Simpan Perubahan
                            </button>
                            <a href="/buku"
                                class="px-6 py-4 text-sm font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
                                Batalkan
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    let preview = document.getElementById('preview');
                    let placeholder = document.getElementById('placeholder');
                    
                    if(preview) {
                        preview.src = e.target.result;
                    } else {
                        placeholder.innerHTML = `<img src="${e.target.result}" id="preview" class="w-full h-full object-cover">`;
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection