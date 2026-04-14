@extends('layout.index')
@section('title', 'Daftar Pengguna')
@section('page_title', 'Daftar Pengguna')
@section('content')
    <div class="p-6 bg-white rounded-lg shadow-md">
        <!-- Header: Search & Tambah -->
        <div class="flex justify-between items-center mb-6">
            <form action="/pengguna" method="GET" class="flex gap-2">
                <div class="relative">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari Username, NIK/NIS, E..."
                        class="w-64 pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition">
                    Cari
                </button>
            </form>

            <button onclick="window.location.href='/pengguna/tambah'"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path
                        d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                </svg>
                Tambah Pengguna
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-sm border-b">
                        <th class="pb-4 font-medium">Profil</th>
                        <th class="pb-4 font-medium">Username</th>
                        <th class="pb-4 font-medium">Nama Lengkap</th>
                        <th class="pb-4 font-medium">Email</th>
                        <th class="pb-4 font-medium text-center">No Telp</th>
                        <th class="pb-4 font-medium text-center">NIK/NIS</th>
                        <th class="pb-4 font-medium">Peran/Role</th>
                        <th class="pb-4 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600">
                    @foreach ($users as $user)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-4">
                                <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                    </svg>
                                </div>
                            </td>
                            <td class="py-4">{{ $user->username }}</td>
                            <td class="py-4">{{ $user->Anggota->nama_lengkap ?? $user->Petugas->nama_lengkap ?? $user->KepalaPerpus->nama_lengkap ?? '-' }}</td>
                            <td class="py-4 text-blue-500">{{ $user->email }}</td>
                            <td class="py-4 text-center">{{ $user->no_telephone }}</td>
                            <td class="py-4 text-center">{{ $user->Anggota->nomer_induk ?? $user->Petugas->nomer_induk ?? $user->KepalaPerpus->nomer_induk ?? '-' }}</td>
                            <td class="py-4">
                                <span class="px-2 py-1 rounded-full bg-gray-100 text-xs">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-4">
                                @php
                                    // Ambil profil yang sesuai berdasarkan role
                                    $profile = null;
                                    if ($user->role === 'Anggota') {
                                        $profile = $user->anggota;
                                    } elseif ($user->role === 'Petugas') {
                                        $profile = $user->petugas;
                                    } elseif ($user->role === 'KepalaPerpus') {
                                        $profile = $user->kepalaPerpus;
                                    }

                                    // Gabungkan data user dan profile untuk dikirim ke JS
                                    
                                    $userData = array_merge($user->toArray(), $profile ? $profile->toArray() : []);
                            //    dd($userData);
                               @endphp
                                <div class="flex justify-center gap-2">
                                    <button onclick="openDetailModal({{ json_encode($userData) }})"
                                        class="p-1 text-green-500 hover:bg-green-50 rounded" title="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button onclick="window.location.href='/pengguna/{{ $user->id }}/edit'"
                                        class="p-1 text-orange-400 hover:bg-orange-50 rounded" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        onclick="openDeleteModal('{{ $user->id }}', '{{ $user->nama_lengkap }}')"
                                        class="p-1 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Hapus">
                                        <i class="ph ph-trash text-xl"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto"
                            aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 backdrop-blur-sm transition-opacity"></div>

                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                <div
                                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start">
                                            <div
                                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <i class="ph ph-warning text-2xl text-red-600"></i>
                                            </div>
                                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">
                                                    Konfirmasi Hapus</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">
                                                        Apakah Anda yakin ingin menghapus pengguna <span
                                                            id="deleteUserName" class="font-bold text-gray-700"></span>?
                                                        Data yang sudah dihapus tidak dapat dikembalikan.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                                        <form id="deleteForm" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex w-full justify-center rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-all active:scale-95">
                                                Hapus Sekarang
                                            </button>
                                        </form>
                                        <button type="button" onclick="closeDeleteModal()"
                                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Modal Detail --}}

                        <div id="detailModal" class="fixed inset-0 z-50 hidden overflow-y-auto"
                            aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 backdrop-blur-sm transition-opacity"></div>

                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                <div
                                    class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                                    <div
                                        class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                                            <i class="ph ph-user-focus mr-2 text-indigo-600"></i> Detail Pengguna
                                        </h3>
                                        <button onclick="closeDetailModal()"
                                            class="text-gray-400 hover:text-gray-600 transition-colors">
                                            <i class="ph ph-x text-2xl"></i>
                                        </button>
                                    </div>

                                    <div class="bg-white px-8 py-6">
                                        <div class="flex flex-col md:flex-row gap-8">
                                            <div class="flex-shrink-0 flex flex-col items-center space-y-3">
                                                <div
                                                    class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-indigo-50 shadow-md">
                                                    <img id="det-photo" src="" alt="Profile"
                                                        class="w-full h-full object-cover">
                                                </div>
                                                <span id="det-role"
                                                    class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"></span>
                                            </div>

                                            <div class="flex-grow grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Username</p>
                                                    <p id="det-username" class="text-gray-900 font-semibold text-base">
                                                    </p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Email</p>
                                                    <p id="det-email" class="text-gray-900 font-semibold text-base"></p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Nama Lengkap</p>
                                                    <p id="det-nama" class="text-gray-900 font-semibold text-base"></p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Nomor Induk</p>
                                                    <p id="det-nomer-induk" class="text-gray-900 font-semibold text-base">
                                                    </p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Telepon</p>
                                                    <p id="det-telp" class="text-gray-900 font-semibold text-base"></p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Jenis Kelamin</p>
                                                    <p id="det-jk" class="text-gray-900 font-semibold text-base"></p>
                                                </div>
                                                <div class="col-span-full">
                                                    <p
                                                        class="text-gray-400 font-medium uppercase text-[10px] tracking-widest">
                                                        Alamat</p>
                                                    <p id="det-alamat"
                                                        class="text-gray-900 font-semibold leading-relaxed"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 px-6 py-4 flex justify-end">
                                        <button type="button" onclick="closeDetailModal()"
                                            class="px-6 py-2 bg-white border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-between items-center text-sm text-gray-500">
            <p>Showing 1 to 5 of 5 entries</p>
            <div class="flex border rounded overflow-hidden shadow-sm">
                <button class="px-3 py-1 border-r hover:bg-gray-100">&lt;</button>
                <button class="px-3 py-1 border-r bg-slate-800 text-white">1</button>
                <button class="px-3 py-1 border-r hover:bg-gray-100">2</button>
                <button class="px-3 py-1 hover:bg-gray-100">&gt;</button>
            </div>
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

        function openDeleteModal(userId, userName) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const namePlaceholder = document.getElementById('deleteUserName');

            // Set isi modal secara dinamis
            namePlaceholder.innerText = userName;
            form.action = '/pengguna/' + userId + '/delete';

            // Tampilkan modal (hapus class hidden)
            modal.classList.remove('hidden');

            // Tambahkan sedikit efek animasi (opsional)
            document.body.style.overflow = 'hidden'; // Lock scroll
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Unlock scroll
        }

        // Menutup modal jika user klik di luar kotak modal
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                closeDeleteModal();
            }
        }

        //Modal Detail
function openDetailModal(user) {
    const modal = document.getElementById('detailModal');
    
    // Data dari tabel 'users'
    document.getElementById('det-username').innerText = user.username;
    document.getElementById('det-email').innerText = user.email;
    document.getElementById('det-role').innerText = user.role;
    document.getElementById('det-jk').innerText = user.jenis_kelamin === 'Laki - laki' ? 'Laki-laki' : (user.jenis_kelamin === 'Perempuan' ? 'Perempuan' : '-');
    document.getElementById('det-telp').innerText = user.no_telephone ;

    // Data dari tabel profil (anggota/petugas/kepala_perpus)
    // Gunakan optional chaining atau default value jika data profil kosong
    document.getElementById('det-nama').innerText = user.nama_lengkap || '-';
    document.getElementById('det-nomer-induk').innerText = user.nomer_induk || '-';
    document.getElementById('det-alamat').innerText = user.alamat || '-';

    // Foto Profil
    const photoImg = document.getElementById('det-photo');
    photoImg.src = user.profile_photo ? '/storage/' + user.profile_photo : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(user.nama_lengkap || 'User');

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Tutup saat klik di luar modal
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target == modal) {
                closeDetailModal();
            }
        });
    </script>
@endsection
