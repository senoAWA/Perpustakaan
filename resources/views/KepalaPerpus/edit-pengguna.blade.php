 @extends('layout.index')

 @section('title', 'Tambah Pengguna Baru')
 @section('page_title', 'Tambah Pengguna Baru')

 @section('content')
     <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
         <div class="max-w-4xl mx-auto">
             <div class="mb-6">
                 <a href="/pengguna"
                     class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition-colors">
                     <i class="ph ph-caret-left mr-2 text-lg"></i>
                     Kembali ke Daftar Pengguna
                 </a>
             </div>

             <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                 <div class="px-8 py-6 border-b border-gray-100 bg-white">
                     <div class="flex items-center">
                         <div class="p-3 bg-indigo-50 rounded-lg mr-4">
                             <i class="ph ph-user-plus text-2xl text-indigo-600"></i>
                         </div>
                         <div>
                             <h3 class="text-xl font-bold text-gray-900">Tambah Pengguna Baru</h3>
                             <p class="text-sm text-gray-500">Lengkapi formulir di bawah untuk mendaftarkan pengguna baru ke
                                 sistem.</p>
                         </div>
                     </div>
                 </div>

                 <form action="/pengguna/{{ $user->id }}/update" method="POST" enctype="multipart/form-data"
                     class="p-8">
                     @csrf
                     @method('PUT')
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-user-circle mr-2"></i> Username
                             </label>
                             <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                 maxlength="14"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('username') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                 placeholder="Contoh: user123">
                             @error('username')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-envelope-simple mr-2"></i> Email
                             </label>
                             <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                 placeholder="alamat@email.com">
                             @error('email')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-identification-card mr-2"></i> Nama Lengkap
                             </label>
                             <input type="text" name="nama_lengkap"
                                 value="{{ old('nama_lengkap', optional($user->anggota)->nama_lengkap ?? (optional($user->petugas)->nama_lengkap ?? optional($user->kepalaperpus)->nama_lengkap)) }}"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('nama_lengkap') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                 placeholder="Nama sesuai identitas">
                             @error('nama_lengkap')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-hash mr-2"></i> Nomor Induk
                             </label>
                             <input type="text" name="nomer_induk"
                                 value="{{ old('nomer_induk', optional($user->anggota)->nomer_induk ?? (optional($user->petugas)->nomer_induk ?? optional($user->kepalaperpus)->nomer_induk)) }}"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('nomer_induk') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                 placeholder="Masukkan NIP / NIS">
                             @error('nomer_induk')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-phone mr-2"></i> No. Telepon
                             </label>
                             <input type="text" name="no_telephone"
                                 value="{{ old('no_telephone', $user->no_telephone) }}"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('no_telepon') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                 placeholder="0812xxxx">
                             @error('no_telephone')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-lock mr-2"></i> Password
                             </label>
                             <div class="relative">
                                 <input type="password" name="password" id="password"
                                     class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                                     placeholder="Min. 6 Karakter">

                                 <button type="button" id="togglePassword"
                                     class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-600">
                                     <i class="ph ph-eye text-xl" id="eyeIcon"></i>
                                 </button>
                             </div>
                             @error('password')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-shield-check mr-2"></i> Role
                             </label>
                             @php
                                 $role = old('role', $user->role);
                             @endphp

                             <select name="role"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('role') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none appearance-none">

                                 <option value="">-- Pilih Role --</option>

                                 <option value="KepalaPerpus" {{ $role == 'KepalaPerpus' ? 'selected' : '' }}>
                                     KepalaPerpus
                                 </option>

                                 <option value="Petugas" {{ $role == 'Petugas' ? 'selected' : '' }}>
                                     Petugas
                                 </option>

                                 <option value="Anggota" {{ $role == 'Anggota' ? 'selected' : '' }}>
                                     Anggota
                                 </option>

                             </select>
                             @error('role')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-gender-intersex mr-2"></i> Jenis Kelamin
                             </label>
                             @php
                                 $jk = old(
                                     'jenis_kelamin',
                                     optional($user->kepalaperpus)->jenis_kelamin ??
                                         (optional($user->anggota)->jenis_kelamin ??
                                             optional($user->petugas)->jenis_kelamin),
                                 );
                             @endphp
                             <select name="jenis_kelamin"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('jenis_kelamin') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none appearance-none">
                                 <option value="">-- Pilih --</option>
                                 <option value="Laki - laki" {{ $jk == 'Laki - laki' ? 'selected' : '' }}>Laki-laki
                                 </option>
                                 <option value="Perempuan" {{ $jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                             </select>
                             @error('jenis_kelamin')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-calendar mr-2"></i> Tanggal Lahir
                             </label>
                             <input type="date" name="tanggal_lahir"
                                 value="{{ old('tanggal_lahir', optional($user->kepalaperpus)->tanggal_lahir ?? (optional($user->kepalaperpus)->tanggal_lahir ?? (optional($user->petugas)->tanggal_lahir ?? $user->tanggal_lahir))) }}"
                                 class="w-full px-4 py-2.5 rounded-xl border @error('tanggal_lahir') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none text-gray-600">
                             @error('tanggal_lahir')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                 <i class="ph ph-camera mr-2"></i> Foto Profil
                             </label>
                             <div
                                 class="mt-1 flex items-center justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-xl hover:border-indigo-400 transition-colors bg-gray-50">
                                 <div class="space-y-1 text-center">
                                     <i class="ph ph-image-square text-3xl text-gray-400"></i>
                                     <div class="flex text-sm text-gray-600">
                                         <label for="file-upload"
                                             class="relative cursor-pointer bg-transparent rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                             <span>Unggah file</span>
                                             <input id="file-upload" name="profile_photo" type="file"
                                                 class="sr-only">
                                         </label>
                                         <p class="pl-1 text-gray-500">atau drag & drop</p>
                                     </div>
                                     <p class="text-xs text-gray-500">PNG, JPG, JPEG hingga 2MB</p>
                                 </div>
                             </div>
                             @error('profile_photo')
                                 <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                         class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                             @enderror
                         </div>
                     </div>

                     <div class="mt-6">
                         <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                             <i class="ph ph-map-pin-line mr-2"></i> Alamat Lengkap
                         </label>
                         @php
                             $alamat = old(
                                 'alamat',
                                 optional($user->kepalaperpus)->alamat ??
                                     (optional($user->anggota)->alamat ?? optional($user->petugas)->alamat),
                             );
                         @endphp
                         <textarea name="alamat" rows="3"
                             class="w-full px-4 py-2.5 rounded-xl border @error('alamat') border-red-500 bg-red-50 @else border-gray-200 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none"
                             placeholder="Masukkan alamat lengkap tempat tinggal...">{{ $alamat }}</textarea>
                         @error('alamat')
                             <p class="mt-1.5 text-xs text-red-500 flex items-center"><i
                                     class="ph ph-warning-circle mr-1"></i> {{ $message }}</p>
                         @enderror
                     </div>

                     <div class="mt-10 flex items-center justify-end space-x-4 border-t border-gray-100 pt-8">
                         <a href="/pengguna"
                             class="px-6 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">
                             Batal
                         </a>
                         <button type="submit"
                             class="inline-flex items-center px-8 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-100 transition-all active:scale-95">
                             <i class="ph ph-floppy-disk mr-2 text-lg"></i>
                             Simpan Pengguna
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

     <script>
         const togglePassword = document.querySelector('#togglePassword');
         const password = document.querySelector('#password');
         const eyeIcon = document.querySelector('#eyeIcon');

         togglePassword.addEventListener('click', function(e) {
             // Toggle tipe input
             const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
             password.setAttribute('type', type);

             // Toggle ikon Phosphor
             if (type === 'password') {
                 eyeIcon.classList.remove('ph-eye-slash');
                 eyeIcon.classList.add('ph-eye');
             } else {
                 eyeIcon.classList.remove('ph-eye');
                 eyeIcon.classList.add('ph-eye-slash');
             }
         });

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
     </script>
 @endsection
