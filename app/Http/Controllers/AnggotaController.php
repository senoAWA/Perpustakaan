<?php

namespace App\Http\Controllers;

use App\Models\anggota;
use App\Models\Buku;
use App\Models\notif;
use App\Models\peminjaman;
use App\Models\pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function dashboardAnggota()
    {
        $peminjaman = peminjaman::where('anggota_id', Auth::user()->Anggota->id ?? null)
            ->where('status', 'dipinjam')->count();
        $pengembalian = peminjaman::where('anggota_id', Auth::user()->Anggota->id ?? null)
            ->where('status', 'dikembalikan')->count();

        // Ambil Data Anggota
        $anggota = Auth::user();
        // dd($anggota);

        // Presentase Kelengkapan Profile
        // General (username, email, telephone)
        if ($anggota->username && $anggota->email && $anggota->no_telephone) {
            $general = 30;
        } else {
            $general = 0;
        }
        // Foto
        if ($anggota->profile_photo) {
            $foto = 20;
        } else {
            $foto = 0;
        }
        // Nama anggota
        $nama_lengkap = optional($anggota->anggota)->nama_lengkap ? 10 : 0;
        // Nomor induk
        $nomer_induk = optional($anggota->anggota)->nomer_induk ? 10 : 0;
        // Jenis kelamin
        $jk = optional($anggota->anggota)->jenis_kelamin ? 10 : 0;
        // Tanggal lahir
        $tgl_lahir = optional($anggota->anggota)->tanggal_lahir ? 10 : 0;
        // Alamat
        $alamat = optional($anggota->anggota)->alamat ? 10 : 0;

        $total = $general + $foto + $nama_lengkap + $nomer_induk + $jk + $tgl_lahir + $alamat;
        return view('anggota.dashboard-anggota', [
            "title" => "Dashboard Anggota",
            "page_title" => "Dashboard Anggota",
            "buku" => Buku::all(),
            "peminjaman" => $peminjaman,
            "pengembalian" => $pengembalian,
            "total" => $total,
        ]);
    }

    public function daftarBuku(Request $request)
    {
        // Ambil input search dari URL
        $search = $request->query('search');

        // Mulai query buku
        $queryBuku = Buku::query();

        // Jika ada input search, filter berdasarkan judul atau penulis
        if ($search) {
            $queryBuku->where('judul_buku', 'like', '%' . $search . '%')
                ->orWhere('penulis', 'like', '%' . $search . '%');
        }

        return view('anggota.daftar-buku', [
            "title" => "Daftar Buku",
            "page_title" => "Daftar Buku",
            // Ambil hasilnya (pake get() atau paginate())
            "buku" => $queryBuku->get(),
            "anggota" => anggota::all()
        ]);
    }

    public function detailBuku(buku $buku)
    {
        return view('anggota.detail-buku', [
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
        $pengajuan = peminjaman::whereIn('status', ['menunggu_konfirmasi', 'menunggu_pembayaran', 'pending', 'dipinjam'])
            ->where('anggota_id', $anggota_id)
            ->paginate(10);

        // Ambil Data Pengembalian Berdasarkan Anggota Id
        $pengembalian = pengembalian::with([
            'peminjaman.anggota',
            'peminjaman.buku'
        ])
            ->where('status', 'selesai')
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

    public function notif($id)
    {
        $notif = notif::where('anggota_id', $id)->get();
        return view('anggota.notif', [
            "title" => "Notifikasi",
            "page_title" => "Notifikasi",
            "notifikasi" => $notif
        ]);
    }

    public function updateNotif($id)
    {
        $notif = notif::where('anggota_id', $id)->get();
        foreach ($notif as $n) {
            $n->status = "read";
            $n->save();
        }
        return back()->with('success', 'Notifikasi Berhasil Diperbarui');
    }
}
