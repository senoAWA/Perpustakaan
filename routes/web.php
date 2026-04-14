<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KepalaController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\isAnggota;
use App\Http\Middleware\isKepalaPerpus;
use App\Http\Middleware\isPetugas;
use App\Http\Middleware\isPetugasKepala;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//cek apakah sudah login atau belum
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        // Cek Sesuai Role Nya Masing Masing
        if (Auth::user()->role === "Anggota") {
            // Anggota
            return redirect('/dashboard-anggota');
        } else if (Auth::user()->role === "Petugas") {
            // Petugas
            return redirect('/dashboard-petugas');
        } else if (Auth::user()->role === "KepalaPerpus") {
            // Kepala perpustakaan
            return redirect('/dashboard-kepala-perpustakaan');
        }
    });
});


Route::middleware('guest')->group(function () {
    Route::get('/Login', [AuthController::class, 'Login'])->name('login');
    Route::get('/Regist', [AuthController::class, 'Regist']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/masuk', [AuthController::class, 'masuk']);
});

Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware(isAnggota::class)->group(function () {
    Route::get('/dashboard-anggota', [AnggotaController::class, 'dashboardAnggota']);
    Route::get('/daftar-buku', [AnggotaController::class, 'daftarBuku']);
    Route::get('/profile-anggota', [ProfileController::class, 'profileAnggota']);
    Route::get('/detail-buku/{buku:id}', [AnggotaController::class, 'detailBuku']);
    Route::post('/ajukan-pinjaman', [PeminjamanController::class, 'ajukanBuku']);
    Route::get('/peminjaman', [AnggotaController::class, 'peminjaman']);
    Route::post('/pengembalian', [AnggotaController::class, 'pengembalian']);
    Route::get('/notif/{anggota:id}', [AnggotaController::class, 'notif']);
    Route::put('/update-notif/{anggota:id}', [AnggotaController::class, 'updateNotif']);
    
    });

    Route::put('/update-profile', [ProfileController::class, 'profile_update'])->middleware('auth');

Route::middleware( isPetugas::class)->group(function () {
    Route::get('/dashboard-petugas', [PetugasController::class, 'dashboardPetugas']);
    Route::get('/pengajuan-pinjam', [PetugasController::class, 'pengajuan']);
    Route::post('/pengajuan-store', [PetugasController::class, 'pengajuanStore']);
    Route::get('/profile-petugas', [PetugasController::class, 'profilePetugas']);
    Route::post('/pengajuan-konfirmasi', [PetugasController::class, 'pengajuanKonfirmasi']);
    Route::get('/pengembalian-buku', [PetugasController::class, 'pengembalian_buku']);
    Route::put('/pengembalian-konfirmasi/{pengembalian:id}', [PetugasController::class, 'pengembalianKonfirmasi']);
    Route::get('/denda-buku', [PetugasController::class, 'denda_buku']);
    Route::put('/denda-konfirmasi/{id}', [PetugasController::class, 'dendaKonfirmasi']);
    Route::put('/update-denda/{denda:id}', [PetugasController::class, 'updateDenda']);
});

Route::middleware( isKepalaPerpus::class)->group(function () {
    Route::get('/dashboard-kepala-perpustakaan', [KepalaController::class, 'dashboardKepalaPerpustakaan']);
    Route::get('/profile-kepala-perpus', [KepalaController::class, 'profileKepalaPerpustakaan']);
    Route::get('/pengguna', [KepalaController::class, 'pengguna']);
    Route::get('/pengguna/tambah', [KepalaController::class, 'pengguna_tambah']);
    Route::post('/pengguna/tambah/store', [KepalaController::class, 'pengguna_tambah_store']);
    Route::get('/pengguna/{user:id}/edit', [KepalaController::class, 'edit_pengguna']);
    Route::put('/pengguna/{user:id}/update', [KepalaController::class, 'update_pengguna']);
    Route::delete('/pengguna/{user:id}/delete', [KepalaController::class, 'delete_pengguna']);
    Route::get('/riwayat-denda-buku', [KepalaController::class, 'riwayatDendaBuku']);
    });
    
    
Route::middleware( isPetugasKepala::class)->group(function () {
    Route::get('/buku', [BukuController::class, 'index']);
    Route::get('/buku/create', [BukuController::class, 'create']);
    Route::post('/buku/store', [BukuController::class, 'store']);
    Route::get('/buku/{buku:id}/edit', [BukuController::class, 'edit']);
    Route::put('/buku/{buku:id}/update', [BukuController::class, 'update']);
    Route::delete('/buku/{buku:id}/delete', [BukuController::class, 'destroy']);
    Route::get('/riwayat', [PdfController::class, 'riwayat']);
    Route::get('/export-pdf', [PdfController::class, 'exportPdf']);
});
