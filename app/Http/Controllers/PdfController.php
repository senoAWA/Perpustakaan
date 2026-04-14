<?php

namespace App\Http\Controllers;

use App\Models\peminjaman;
use App\Models\pengembalian;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function riwayat()
    {
        $dipinjam = peminjaman::all()->where('status', 'dipinjam');
        $dikembalikan = peminjaman::all()->where('status', 'dikembalikan');
        $lunas = pengembalian::all()->where('status', 'selesai')->whereNotNull('denda');
        // dd($riwayat);
        return view('KepalaPerpus.riwayat', [
            "title" => "Riwayat Peminjaman Buku",
            "page_title" => "Riwayat Peminjaman Buku",
            "dipinjam" => $dipinjam,
            "dikembalikan" => $dikembalikan,
            "lunas" => $lunas,
        ]);
    }


    public function exportPdf()
    {
        //  Ambil data dari database
        $dipinjam = peminjaman::all()->where('status', 'dipinjam');
        $dikembalikan = peminjaman::all()->where('status', 'dikembalikan');
        $lunas = pengembalian::all()->where('status', 'selesai')->whereNotNull('denda');


        //  Load view + kirim data ke view
        $pdf = Pdf::loadView('KepalaPerpus.cetak-pdf', compact('dipinjam', 'dikembalikan', 'lunas'));

        //  Return sebagai file PDF (download)
        return $pdf->download('riwayat.pdf');
    }
}
