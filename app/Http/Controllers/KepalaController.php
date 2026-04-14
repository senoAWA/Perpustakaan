<?php

namespace App\Http\Controllers;

use App\Models\anggota;
use App\Models\Buku;
use App\Models\kepalaperpus;
use App\Models\peminjaman;
use App\Models\pengembalian;
use App\Models\petugas;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KepalaController extends Controller
{
    public function dashboardKepalaPerpustakaan()
    {
        $buku = Buku::all()->count();
        $user = User::all()->count();
        $hari_ini = peminjaman::whereDate('tanggal_pinjam', Carbon::now()->format('Y-m-d'))->count();

        return view('KepalaPerpus.dashboard', [
            "title" => "Dashboard Kepala Perpustakaan",
            "page_title" => "Dashboard Kepala Perpustakaan",
            "buku" => $buku,
            "user" => $user,
            "hari_ini" => $hari_ini,
        ]);
    }

    public function RiwayatDendaBuku()
    {
        $denda_dibayar = pengembalian::whereIn('status', ['selesai'])
            ->whereNotNull('denda')
            ->paginate(10);
        return view('KepalaPerpus.denda', [
            "title" => "Riwayat Denda Buku",
            "page_title" => "Riwayat Denda Buku",
            "denda_dibayar" => $denda_dibayar,
        ]);
    }

    public function profileKepalaPerpustakaan()
    {
        return view('KepalaPerpus.profile', [
            "title" => "Profile Kepala Perpustakaan",
            "page_title" => "Profile Kepala Perpustakaan",
        ]);
    }

    public function pengguna(Request $request)
    {
        // Gunakan trim() supaya kalau user typo spasi di awal/akhir tidak error
        $cari = trim($request->input('cari'));

        $users = User::query()
            ->when($cari, function ($query) use ($cari) { // Level 1: Masuk ke query utama
                $query->where(function ($subQuery) use ($cari) { // Level 2: Masuk ke grouping orWhere
                    $subQuery->where('username', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");

                    // Level 3: Masuk ke dalam orWhereHas (Relasi Anggota)
                    $subQuery->orWhereHas('anggota', function ($q) use ($cari) {
                        $q->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nomer_induk', 'like', "%{$cari}%");
                    });

                    // Level 3: Masuk ke dalam orWhereHas (Relasi Petugas)
                    $subQuery->orWhereHas('petugas', function ($q) use ($cari) {
                        $q->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nomer_induk', 'like', "%{$cari}%");
                    });

                    // Level 3: Masuk ke dalam orWhereHas (Relasi Kepala Perpus)
                    $subQuery->orWhereHas('kepalaPerpus', function ($q) use ($cari) {
                        $q->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nomer_induk', 'like', "%{$cari}%");
                    });
                });
            })->orderByRaw("FIELD(role, 'KepalaPerpus', 'Petugas', 'Anggota')")
            ->paginate(5)
            ->withQueryString();
        return view('KepalaPerpus.pengguna', [
            "title"      => "Manajemen Pengguna",
            "page_title" => "Daftar Pengguna",
            "users"      => $users,
            "cari"       => $cari
        ]);
    }
    public function pengguna_tambah()
    {
        return view('KepalaPerpus.tambah-pengguna', [
            "title" => "Tambah Pengguna Baru",
            "page_title" => "Tambah Pengguna Baru",
        ]);
    }


    public function pengguna_tambah_store(Request $request)
    {
        // dd($request->all());
        // Validasi Input
        $request->validate([
            "username" => "required|max:14|unique:users,username",
            "no_telephone" => "required|numeric|digits_between:10,15",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6",
            "role"     => "required",
            "profile_photo" => "nullable|image|mimes:jpeg,png,jpg|max:2048",
            "nama_lengkap" => "required|string|min:4|max:32",
            "nomer_induk" => "required|string|min:6|unique:anggota,nomer_induk|unique:petugas,nomer_induk|unique:kepalaperpus,nomer_induk",
            "jenis_kelamin" => "required",
            "tanggal_lahir" => "required|date",
            "alamat" => "required|min:10",
        ], [
            "username.required" => "Username wajib diisi",
            "username.max" => "Username maksimal 14 karakter",
            "username.unique" => "Username sudah digunakan",
            "no_telephone.required" => "No telephone wajib diisi",
            "no_telephone.numeric" => "No telephone harus berupa angka",
            "no_telephone.digits_between" => "No telephone harus antara 10 sampai 15 digit",
            "email.required" => "Email wajib diisi",
            "email.email" => "Email tidak valid",
            "email.unique" => "Email sudah digunakan",
            "password.required" => "Password wajib diisi.",
            "password.min" => "Password minimal 6 karakter.",
            "role"   =>   "Role Harus Di Isi",
            "tanggal_lahir.date" => "Tanggal Lahir harus berupa tanggal",
            "tanggal_lahir.required" => "Tanggal Lahir harus di isi",
            "nama_lengkap.string" => "Nama Lengkap harus berupa string",
            "nama_lengkap.required" => "Nama Lengkap Harus di isi",
            "nama_lengkap.min" => "Nama Lengkap minimal 4 karakter",
            "nama_lengkap.max" => "Nama Lengkap maksimal 32 karakter",
            "nomer_induk.string" => "Nomer Induk harus berupa string",
            "nomer_induk.unique" => "Nomer Induk sudah digunakan",
            "nomer_induk.min" => "Nomer Induk minimal 6 karakter",
            "nomer_induk.required" => "Nomer Induk harus di isi",
            "alamat.min" => "Alamat Lengkap  minimal 10 karakter",
            "alamat.required" => "Alamat Lengkap harus di isi",
            "profile_photo.image" => "Profile Photo harus berupa gambar",
            "profile_photo.mimes" => "Profile Photo harus berupa file dengan ekstensi jpeg, png, jpg",
            "profile_photo.max" => "Profile Photo maksimal berukuran 2MB",
        ]);

        // Inisialisasi Variabel Profile Photo
        $profilePhoto = null;

        // Jika Ada File Profile Photo, Simpan File dan Ambil Path-nya
        if ($request->hasFile('profile_photo')) {
            $profilePhoto = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Buat Data User Baru
        $user = User::create([
            "username"        =>    $request->username,
            "no_telephone"      =>    $request->no_telephone,
            "email"           =>    $request->email,
            "password"        => Hash::make($request->password),
            "role"            =>    $request->role,
            "profile_photo"   =>    $profilePhoto
        ]);

        // Cek APabila Role Anggota
        if ($request->role === "Anggota") {
            anggota::create([
                "user_id"         =>   $user->id,
                "nama_lengkap"    =>    $request->nama_lengkap,
                "nomer_induk"     =>    $request->nomer_induk,
                "jenis_kelamin"   =>    $request->jenis_kelamin,
                "tanggal_lahir"   =>    $request->tanggal_lahir,
                "alamat"          =>    $request->alamat,
            ]);
            // Petugas
        } elseif ($request->role === "Petugas") {
            petugas::create([
                "user_id"         =>    $user->id,
                "nama_lengkap"    =>    $request->nama_lengkap,
                "nomer_induk"     =>    $request->nomer_induk,
                "jenis_kelamin"   =>    $request->jenis_kelamin,
                "tanggal_lahir"   =>    $request->tanggal_lahir,
                "alamat"          =>    $request->alamat,
            ]);
            // Kepala Perpustkaan
        } elseif ($request->role === "KepalaPerpus") {
            kepalaperpus::create([
                "user_id"         =>    $user->id,
                "nama_lengkap"    =>    $request->nama_lengkap,
                "nomer_induk"     =>    $request->nomer_induk,
                "jenis_kelamin"   =>    $request->jenis_kelamin,
                "tanggal_lahir"   =>    $request->tanggal_lahir,
                "alamat"          =>    $request->alamat,
            ]);
        }

        return redirect('/pengguna')->with('success', 'Success!, Pengguna berhasil ditambahkan');
    }

    // Edit Pengguna Form
    public function edit_pengguna(User $user)
    {
        return view('KepalaPerpus.edit-pengguna', [
            "user"    =>    $user
        ]);
    }

    // Update Pengguna
    public function update_pengguna(Request $request, User $user)
    {
        // dd($request->all());
        // Validasi Input
        $request->validate([
            "username" => "required|max:14|unique:users,username," . $user->id,
            "no_telephone" => "required|numeric|digits_between:10,15",
            "email" => "required|email|unique:users,email," . $user->id,
            "password"   =>   "nullable|min:6",
            "role"      =>     "required",
            "profile_photo" => "nullable|image|mimes:jpeg,png,jpg|max:2048",
            "tanggal_lahir" => "required|date",
            "nama_lengkap" => "required|string|min:4|max:32",
            "nomer_induk" => "required|string|min:6|unique:anggota,nomer_induk," . optional($user->anggota)->id . "|unique:petugas,nomer_induk," . optional($user->petugas)->id . "|unique:kepalaperpus,nomer_induk," . optional($user->KepalaPerpus)->id,
            "jenis_kelamin" => "required",
            "alamat" => "required|min:10",
        ], [
            "username.required" => "Username wajib diisi",
            "username.max" => "Username maksimal 14 karakter",
            "username.unique" => "Username sudah digunakan",
            "no_telephone.required" => "No telephone wajib diisi",
            "no_telephone.numeric" => "No telephone harus berupa angka",
            "no_telephone.digits_between" => "No telephone harus antara 10 sampai 15 digit",
            "email.required" => "Email wajib diisi",
            "email.email" => "Email tidak valid",
            "email.unique" => "Email sudah digunakan",
            "role.required"  =>    "Role Harus Di Isi",
            "password"       =>     "Password Minimal 6 Kata",
            "tanggal_lahir.date" => "Tanggal Lahir harus berupa tanggal",
            "tanggal_lahir.required" => "Tanggal Lahir harus di isi",
            "nama_lengkap.string" => "Nama Lengkap harus berupa string",
            "nama_lengkap.required" => "Nama Lengkap Harus di isi",
            "nama_lengkap.min" => "Nama Lengkap minimal 4 karakter",
            "nama_lengkap.max" => "Nama Lengkap maksimal 32 karakter",
            "nomer_induk.string" => "Nomer Induk harus berupa string",
            "nomer_induk.unique" => "Nomer Induk sudah digunakan",
            "nomer_induk.min" => "Nomer Induk minimal 6 karakter",
            "nomer_induk.required" => "Nomer Induk harus di isi",
            "alamat.min" => "Alamat Lengkap  minimal 10 karakter",
            "alamat.required" => "Alamat Lengkap harus di isi",
            "profile_photo.image" => "Profile Photo harus berupa gambar",
            "profile_photo.mimes" => "Profile Photo harus berupa file dengan ekstensi jpeg, png, jpg",
            "profile_photo.max" => "Profile Photo maksimal berukuran 2MB",
        ]);

        // CEK FOTO
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            // Simpan Foto Baru dan Update Path Foto di Database
            $fhoto = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $fhoto;
        }

        // CEK PASSWORD
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // CEK ROLE
        $role_saatIni = $user->role;
        // Role Baru dari Request
        $newRole = $request->role;

        // CEK ROLE KEPALA PERPUS
        if ($role_saatIni === 'KepalaPerpus') {
            // Cek Jumlah Kepala Perpus
            $jumlahKepala = User::where('role', 'KepalaPerpus')->count();

            // jika cuma 1 kepala perpus, role tidak boleh diubah
            if ($jumlahKepala <= 1) {
                return back()->with('error', "Gagal Mengubah Role!. Akun Kepala <br> Perpustakaan Hanya Tersedia 1 Saat ini.");
            }
        }

        // Update Data User
        $user->username = $request->username;
        $user->email = $request->email;
        $user->no_telephone = $request->no_telephone;
        $user->role = $newRole;
        $user->save();

        // Ambil data relasi lama jika ada
        $dataRelasi = null;
        if ($role_saatIni === 'Anggota' && $user->anggota) $dataRelasi = $user->anggota;
        if ($role_saatIni === 'Petugas' && $user->petugas) $dataRelasi = $user->petugas;
        if ($role_saatIni === 'KepalaPerpus' && $user->KepalaPerpus) $dataRelasi = $user->KepalaPerpus;

        // Hapus relasi lama jika role berubah
        if ($role_saatIni !== $newRole && $dataRelasi) {
            $dataRelasi->delete();
        }

        // Buat relasi baru sesuai role baru
        switch ($newRole) {
            case 'Anggota':
                $relasi = $user->anggota;
                if (!$relasi) {
                    $relasi = new anggota();
                }
                break;

            case 'Petugas':
                $relasi = $user->petugas;
                if (!$relasi) {
                    $relasi = new petugas();
                }
                break;

            case 'KepalaPerpus':
                $relasi = $user->kepalaPerpus;
                if (!$relasi) {
                    $relasi = new kepalaperpus();
                }
                break;
        }

        // isi data relasi dengan data lama jika ada, atau dari request
        $relasi->user_id = $user->id;
        $relasi->nama_lengkap = $request->nama_lengkap;
        $relasi->nomer_induk = $request->nomer_induk;
        $relasi->jenis_kelamin = $request->jenis_kelamin;
        $relasi->tanggal_lahir = $request->tanggal_lahir;
        $relasi->alamat = $request->alamat;
        $relasi->save();

        return back()->with('success', 'Success!, Pengguna berhasil diperbarui.');
    }


    // Delete Penggguna
    public function delete_pengguna(User $user)
    {
        // Cek Jumlah Kepala Perpus
        $jumlahKepala = User::where('role', 'KepalaPerpus')->count();

        // Jika role KepalaPerpus dan hanya 1, jangan hapus
        if ($user->role === 'KepalaPerpus' && $jumlahKepala <= 1) {
            return back()->with('error', "Gagal!, Tidak dapat Menghapus <br> Akun Default.");
        }

        // Hapus Foto Profil Jika Ada
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->delete($user->id);
        return redirect('/pengguna')->with('success', 'Success!, Berhasil Menghapus Akun.');
    }
}
