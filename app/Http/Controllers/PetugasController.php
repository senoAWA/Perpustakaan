<?php

namespace App\Http\Controllers;

use App\Models\anggota;
use App\Models\Buku;
use App\Models\denda;
use App\Models\notif;
use App\Models\peminjaman;
use App\Models\pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    public function dashboardPetugas()
    {
        $buku = Buku::all()->count();
        $peminjaman = peminjaman::all()->count();
        $hari_ini = peminjaman::whereDate('tanggal_pinjam', Carbon::now()->format('Y-m-d'))->count();
        return view('Petugas.dashboard', [
            "title" => "Dashboard Petugas",
            "page_title" => "Dashboard Petugas",
            "buku" => $buku,
            "peminjaman" => $peminjaman,
            "hari_ini" => $hari_ini,
        ]);
    }

    public function profilePetugas()
    {
        return view('Petugas.profile', [
            "title" => "Profile Petugas",
            "page_title" => "Profile Petugas"
        ]);
    }

    public function profile_update_petugas(Request $request)
    {
        // Logic for updating petugas profile
    }

    public function pengajuan()
    {
        $pengajuan = peminjaman::whereIn('status', ['pending'])
            ->paginate(10);

        // Ambil Data Pengembalian Berdasarkan Anggota Id
        $diterima =  peminjaman::whereIn('status', ['dipinjam'])
            ->paginate(10);
        // dd($diterima);
        return view('Petugas.pengajuan', [
            "title" => "Riwayat Pinjaman Buku",
            "page_title" => "Riwayat Pinjaman Buku",
            "pengajuan"   =>    $pengajuan,
            "diterima" =>   $diterima
        ]);
    }

    // Konfirmasi Terima Peminjaman
    public function pengajuanKonfirmasi(Request $request)
    {
        // dd($request->all());
        $request->validate([
            "tanggal_pengembalian"  =>     "nullable|date",
        ]);

        $data = peminjaman::findOrFail($request->peminjaman_id);
        $tglPinjam = Carbon::parse($data->tanggal_pinjam);
        $tglTempo  = Carbon::parse($request->tanggal_pengembalian)->endOfDay();
        $petugas_id  = Auth::user()->Petugas->id ?? null;


        // Cek Apakah Tgl Jatuh Tempo lebih kecil dari tanggal pinjam
        // Atau tgl tempo kurang dari tgl pinjam
        if ($tglTempo->toDateString() < $tglPinjam->toDateString()) {
            return back()->with('error', 'Tanggal jatuh tempo tidak boleh kurang dari tanggal pinjam');
        }

        // Cek Apakah Stok Buku Tersedia
        $buku = Buku::where('id', $data->buku_id)->first();
        if ($buku->stok_buku === 0) {
            return back()->with('error', 'Mohon Maaf, Sepertinya stok buku ini kosong!');
        }

        // Cek Apakah Pengguna ini sedang pinjam buku sebanyakk 3 buku?
        $pinjaman = peminjaman::where('anggota_id', $data->anggota_id)->where('status', 'dipinjam')->count();
        if ($pinjaman >= 3) {
            return back()->with('error', 'Jumlah Pinjaman Pengguna ini sudah Mencapai batas pinjaman.');
        }

        $data->petugas_id = $petugas_id;
        $anggota_id  = $data->anggota_id;
        $data->tanggal_pengembalian = $tglTempo;
        $data->status = "dipinjam";

        // Kurangi Stok Buku
        $buku->decrement('stock_buku');

        // Simpam Data
        $data->save();

        // Pesan Pemberitahuan
        $pesan = "Peminjaman buku Anda telah disetujui.
                    Rincian:
                    - Judul Buku          : {$data->buku->judul_buku}
                    - Tanggal Pinjam      : " . Carbon::parse($data->tanggal_pinjam)->format('d/m/Y') . "
                    - Tanggal Jatuh Tempo : " . Carbon::parse($request->tanggal_pengembalian)->format('d/m/Y') . "    
                Harap mengembalikan buku sebelum tanggal jatuh tempo untuk menghindari denda.";

        if ($data) {
            // Kirim Pemberitahua ke anggota
            // dd($pesan, $anggota_id); 
            notif::create([
                "anggota_id"   =>    $anggota_id,
                "message"        =>    $pesan
            ]);
            return back()->with('success', 'Peminjaman Berhasil Di Konfirmasi');
        }
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            "alasan"  =>     "required",
        ]);

        $data = peminjaman::findOrFail($id);
        $petugas_id  = Auth::user()->Petugas->id;
        $anggota_id  = $data->anggota_id;
        $alasan = $request->alasan;

        $data->petugas_id = $petugas_id;
        $data->status = "ditolak";

        $data->save();

        if ($data) {
            //Kirim notif ke anggota
            notif::create([
                "anggota_id"   =>    $anggota_id,
                "message"        =>    $alasan
            ]);

            return back()->with('success', 'berhasil menolak pengajuan.');
        }
    }

    //pengembalian
    public function pengembalian_buku()
    {
        $pengembalian = pengembalian::whereIn('status', ['menunggu_konfirmasi'])
            ->paginate(10);

        $denda = denda::first();
        return view('Petugas.pengembalian', [
            "title" => "Pengembalian Buku",
            "page_title" => "Pengembalian Buku",
            "pengembalian"   =>    $pengembalian,
            "denda" => $denda,
        ]);
    }

    public function pengembalianKonfirmasi(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            "total_denda" => "required|numeric",
        ]);

        $data = pengembalian::findOrFail($id);
        // Jika petugas id NuLL
        $user = Auth::user();
        if (!$user->petugas) {
            return back()->with('error', 'Opps!, Profile Kamu Sepertinya Masih Kurang lengkap nih!, silahkan isi data yang lengkap yaaa.');
        }

        // Ambil Data petugas Id
        $petugas_id = Auth::user()->petugas->id;
        /// Ambil Data Anggota Id
        $anggota_id = $data->peminjaman->anggota_id;

        // =====================
        // JENIS (raw data)
        // =====================
        $jenis = [];

        if ($request->is_rusak == 1) $jenis[] = 'rusak';
        if ($request->is_hilang == 1) $jenis[] = 'hilang';
        if ($request->is_terlambat == 1) $jenis[] = 'terlambat';

        $data->jenis = $jenis ? implode(',', $jenis) : null;
        // =====================
        // KETERANGAN (human readable)
        // =====================
        $keterangan = [];

        if ($request->is_rusak) $keterangan[] = 'Buku Rusak';
        if ($request->is_hilang) $keterangan[] = 'Buku Hilang';

        if ($request->is_terlambat) {
            $hari = $data->total_hari_terlambat ?? 0;
            $keterangan[] = "Terlambat {$hari} hari";
        }

        $data->keterangan = $keterangan
            ? implode(', ', $keterangan)
            : 'Tidak ada kendala';

        // =====================
        // UPDATE DATA
        // =====================
        $data->nominal = $request->total_denda;
        $data->peminjaman->petugas_id = $petugas_id;

        // =====================
        // STATUS
        // =====================
        if ($data->nominal > 0) {
            $data->status = "menunggu_pembayaran";
            // =====================
            // UPDATE PEMINJAMAN (WAJIB)
            // =====================
            $peminjaman = $data->peminjaman;
            $peminjaman->status = "menunggu_pembayaran";
            $peminjaman->save();
            // Update Stok
            $buku = $peminjaman->buku;
            $buku->stock_buku += 1;
            $buku->save();
        } else {
            $data->status = "selesai";
            $peminjaman = $data->peminjaman;
            $peminjaman->status = "dikembalikan";
            $peminjaman->save();
            // Update Stok
            $buku = $peminjaman->buku;
            $buku->stock_buku += 1;
            $buku->save();
        }


        $data->save();

        // =====================
        // MESSAGE
        // =====================
        $kondisiText = $data->keterangan;

        if ($data->status === 'menunggu_pembayaran') {
            $message = "Pengembalian dikonfirmasi, namun masih ada denda";

            if ($kondisiText !== 'Tidak ada kendala') {
                $message .= " karena {$kondisiText}";
            }

            $message .= ". Silakan lakukan pembayaran.";
        } else {
            $message = "Pengembalian buku telah selesai";

            if ($kondisiText !== 'Tidak ada kendala') {
                $message .= " dengan kondisi {$kondisiText}";
            } else {
                $message .= " tanpa kendala";
            }

            $message .= ". Terima kasih.";
        }

        // =====================
        // NOTIF
        // =====================
        notif::create([
            "anggota_id" => $anggota_id,
            "message" => $message
        ]);

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi');
    }

    //denda
    public function denda_buku()
    {
        $denda = pengembalian::whereIn('status', ['menunggu_pembayaran'])
            ->paginate(10);
        $denda_dibayar = pengembalian::whereIn('status', ['selesai'])
            ->whereNotNull('denda')
            ->paginate(10);
        return view('Petugas.denda', [
            "title" => "Denda Buku",
            "page_title" => "Denda Buku",
            "denda"   =>    $denda,
            "denda_dibayar" => $denda_dibayar,
            "dendaa" => denda::first(),
        ]);
    }

    public function dendaKonfirmasi(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1'
        ]);

        // Ambil data
        $data = pengembalian::findOrFail($id);

        $petugas_id = Auth::user()->petugas->id;
        $anggota_id = $data->peminjaman->anggota_id;

        // Tambahkan pembayaran (akumulasi)
        $data->jumlah_bayar += $request->jumlah_bayar;

        // Hitung sisa denda
        $sisa = $data->nominal - $data->jumlah_bayar;

        // Cek apakah sudah lunas
        if ($sisa <= 0) {
            $data->status = "selesai";
            $data->peminjaman->status = "dikembalikan";

            $data->save();
            $data->peminjaman->save();

            // Notifikasi lunas
            notif::create([
                "anggota_id" => $anggota_id,
                "message" => "Denda Anda telah lunas. Terima kasih."
            ]);

            return back()->with('success', 'Denda lunas');
        }

        // 6. Kalau belum lunas
        $data->save();

        notif::create([
            "anggota_id" => $anggota_id,
            "message" => "Pembayaran diterima, namun belum lunas."
        ]);

        return back()->with('success', 'Pembayaran diterima, belum lunas');
    }

    public function updateDenda(Request $request, $id)
    {
        $data = denda::findOrFail($id);
        $data->harga_denda = $request->harga_denda;
        $data->save();
        return back()->with('success', 'Denda berhasil diperbarui');
    }
}
