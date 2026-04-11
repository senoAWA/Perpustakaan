<?php

namespace App\Http\Controllers;

use App\Models\anggota;
use App\Models\Buku;
use App\Models\peminjaman;
use App\Models\pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function dashboardAnggota()
    {
        return view('anggota.dashboard-anggota',[
            "title" => "Dashboard Anggota",
            "page_title" => "Dashboard Anggota",
            "buku" => Buku::all()
        ]);
    }

    public function daftarBuku()
    {
        return view('anggota.daftar-buku',[
            "title" => "Daftar Buku",
            "page_title" => "Daftar Buku",
            "buku" => Buku::all(),
            "anggota" => anggota::all()
        ]);
    }

    public function detailBuku(buku $buku){
        return view('anggota.detail-buku',[
            "title" => "Detail Buku",
            "page_title" => "Detail Buku",
            "buku" => $buku
        ]); 
    }
    public function peminjaman()
    {
        // Ambil Data Anggota Id
        $anggota_id = Auth::user()->Anggota->id ?? null;
        // Ambil Data Pengajuan dan Pengembalian Berdasarkan Anggota Id
        $pengajuan = peminjaman::whereIn('status', ['menunggu_konfirmasi','menunggu_pembayaran', 'pending'])
            ->where('anggota_id', $anggota_id)
            ->paginate(10);

        // Ambil Data Pengembalian Berdasarkan Anggota Id
        $pengembalian = pengembalian::with([
            'peminjaman.anggota',
            'peminjaman.buku'
        ])
            ->where('status', 'dikembalikan')
            ->whereHas('peminjaman', function ($query) use ($anggota_id) {
                $query->where('anggota_id', $anggota_id);
            })
            ->paginate(10);
        // dd($pengembalians);

        return view('Anggota.peminjaman', [
            "title" => "Riwayat Pinjaman Buku",
            "page_title" => "Riwayat Pinjaman Buku",
            "pengajuan"   =>    $pengajuan,
            "pengembalian" =>   $pengembalian
        ]);
    }

    public function pengembalian(Request $request)
    {
        // Ambil Data Peminjaman
        $peminjaman = peminjaman::findOrFail($request->peminjaman_id);
        
        // Waktu Hari Ini
        $hariIni = Carbon::today();
        // Waktu Jatuh Tempo
        $jatuhTempo = Carbon::parse($peminjaman->tanggaal_pengembalian)->startOfDay();

        // hitung selisih hari
        $terlambat = 0;

        // Jika Hari Ini Lebih Besar Dari Jatuh Tempo, maka hitung keterlambatan
        if ($hariIni->gt($jatuhTempo)) {
            $terlambat = $jatuhTempo->diffInDays($hariIni);
            }

            //ubah status peminjaman menjadi menunggu konfirmasi
            $peminjaman->status = "menunggu_konfirmasi";
            $peminjaman->save();
        
        // Buat Data Pengembalian
        pengembalian::create([
            "peminjaman_id"   =>   $peminjaman->id,
            "total_hari_terlambat" => $terlambat,
            "tanggal_kembalikan"   => Carbon::today(),
            "status"        =>   "menunggu_konfirmasi"
        ]);

        return back()->with('success', 'Ajukan Pengembalian Berhasil, silahkan menunggu konfirmasi..');
    }

}
