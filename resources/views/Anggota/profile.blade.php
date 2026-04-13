@extends('layout.index')

@section('title', 'Edit Profile')
@section('page_title', 'Edit Profile')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 mt-4 mb-10">
            <h3 class="text-xl font-extrabold text-gray-800 mb-8">Edit Profile</h3>

            <form action="/update-profile" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Profile Picture Section -->
                <div class="flex items-center gap-6 mb-10">
                    <div class="relative group">
                        <img id="preview-image"
                            src="{{ Auth::user()->profile_photo
                                ? asset('storage/' . Auth::user()->profile_photo)
                                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->username) . '&background=random' }}"
                            class="w-24 h-24 rounded-full object-cover border-4 border-gray-50 shadow-md" alt="Profile">
                        <label
                            class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <i class="ph-bold ph-camera text-white text-xl"></i>
                            <input type="file" name="profile_photo" class="hidden" onchange="previewFile()">
                        </label>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">{{ Auth::user()->username }}</h4>
                        <p class="text-gray-500 text-sm">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <!-- Input Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                    <!-- Username -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', Auth::user()->username) }}"
                            class="w-full px-5 py-3 rounded-xl border @error('username') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                            class="w-full px-5 py-3 rounded-xl border @error('email') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap"
                            value="{{ old('nama_lengkap', Auth::user()->anggota->nama_lengkap ?? '') }}"
                            class="w-full px-5 py-3 rounded-xl border @error('nama_lengkap') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('nama_lengkap')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomer Induk (Baru) -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Nomer Induk</label>
                        <input type="text" name="nomer_induk"
                            value="{{ old('nomer_induk', Auth::user()->anggota->nomer_induk ?? '') }}"
                            class="w-full px-5 py-3 rounded-xl border @error('nomer_induk') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('nomer_induk')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No Telephone -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">No Telephone</label>
                        <input type="text" name="no_telepon"
                            value="{{ old('no_telephone', Auth::user()->no_telephone ?? '') }}"
                            class="w-full px-5 py-3 rounded-xl border @error('no_telephone') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('no_telephone')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir (Baru) -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', Auth::user()->anggota->tanggal_lahir ?? '') }}"
                            class="w-full px-5 py-3 rounded-xl border @error('tanggal_lahir') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin (Baru) -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin"
                            class="w-full px-5 py-3 rounded-xl border @error('jenis_kelamin') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600 appearance-none">
                            <option value="" disabled
                                {{ old('jenis_kelamin', Auth::user()->anggota->jenis_kelamin ?? '') == '' ? 'selected' : '' }}>
                                Pilih Jenis Kelamin</option>
                            <option value="Laki-laki"
                                {{ old('jenis_kelamin', Auth::user()->anggota->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan"
                                {{ old('jenis_kelamin', Auth::user()->anggota->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat (Full Width) -->
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-bold text-gray-800 ml-1">Alamat</label>
                        <textarea name="alamat" rows="3"
                            class="w-full px-5 py-3 rounded-xl border @error('alamat') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-orange-500 outline-none transition-all text-gray-600">{{ old('alamat', Auth::user()->anggota->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Button -->
                <div class="mt-12 flex justify-center">
                    <button type="submit"
                        class="bg-[#651110] text-white px-16 py-3 rounded-xl font-bold hover:bg-[#2b0808] transition-colors shadow-lg">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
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



    <!-- Script Preview Gambar (Opsional) -->
    <script>
        function previewFile() {
            const preview = document.getElementById('preview-image');
            const file = document.querySelector('input[type=file]').files[0];
            const reader = new FileReader();

            reader.onloadend = function() {
                preview.src = reader.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }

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
