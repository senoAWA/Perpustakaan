<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\pengaturan;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class PeminjamanController extends Controller
{
    // Ajukan Pinjaman Buku
public function ajukanBuku(Request $request)
{
    $user = Auth::user();

    if (!$user->anggota) {
        return back()->with('error', 'Profil belum lengkap.');
    }

    $anggota_id = $user->anggota->id;
    $buku_id = $request->buku_id;

    $pengaturan = pengaturan::first();
    $durasi_max = (int) $pengaturan->max_tanggal_pinjam;
    $max_pinjaman = (int) $pengaturan->max_pinjam;

    $hariIni = Carbon::today();
    $batasMaxTanggal = Carbon::today()->addDays($durasi_max);

    $tanggal_pinjam = $request->tanggal_pinjam
        ? Carbon::parse($request->tanggal_pinjam)
        : $hariIni;

        $max = Peminjaman::where('anggota_id', $anggota_id)
        ->where('status', 'dipinjam')
        ->count();
    // ❗ VALIDASI FIX
    if ($max >= $max_pinjaman) {
        return back()->with('error', 'Batas pinjaman mencapai batas maksimal.');
    }

    if ($tanggal_pinjam > $batasMaxTanggal) {
        return back()->with('error', 'Melebihi batas maksimal booking.');
    }

    $buku = Buku::findOrFail($buku_id);

    if ($buku->stock_buku <= 0) {
        return back()->with('error', 'Stok buku habis.');
    }

    // cek pinjaman aktif
    if (Peminjaman::where('anggota_id', $anggota_id)
        ->where('status', 'dipinjam')
        ->count() >= $max_pinjaman) {
        return back()->with('error', 'Batas pinjaman tercapai.');
    }

    // cek pending
    if (Peminjaman::where('anggota_id', $anggota_id)
        ->where('status', 'pending')
        ->count() >= 2) {
        return back()->with('error', 'Terlalu banyak pengajuan pending.');
    }

    // VALIDASI tanggal pengembalian
    if ($request->tanggal_pengembalian) {
        $tanggal_kembali = Carbon::parse($request->tanggal_pengembalian);

        if ($tanggal_kembali < $tanggal_pinjam) {
            return back()->with('error', 'Tanggal pengembalian tidak valid.');
        }

        if ($tanggal_kembali > $batasMaxTanggal) {
            return back()->with('error', 'Tanggal pengembalian melebihi batas.');
        }
    }

    // CREATE (CLEAN)
    Peminjaman::create([
        "buku_id" => $buku_id,
        "anggota_id" => $anggota_id,
        "tanggal_pinjam" => $tanggal_pinjam,
        "tanggal_pengembalian" => $request->tanggal_pengembalian ?? null
    ]);

    return back()->with('success', 'Pengajuan berhasil.');
}

    public function kembalikanBuku($id)
    {
        // Ambil Data Peminjaman
        $peminjaman = Peminjaman::findOrFail($id);

        // Waktu Hari Ini
        $hariIni = Carbon::today();
        // Waktu Jatuh Tempo
        $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();

        // hitung selisih hari
        $terlambat = 0;

        // Jika Hari Ini Lebih Besar Dari Jatuh Tempo, maka hitung keterlambatan
        if ($hariIni->gt($jatuhTempo)) {
            $terlambat = $jatuhTempo->diffInDays($hariIni);
        }

        // Buat Data Pengembalian
        Pengembalian::create([
            "peminjam_id"   =>   $peminjaman->id,
            "total_hari_terlambat" => $terlambat,
            "tanggal_kembalikan"   => Carbon::today(),
            "status"        =>   "menunggu"
        ]);

        return back()->with('success', 'Ajukan Pengembalian Berhasil, silahkan menunggu konfirmasi..');
    }
}
