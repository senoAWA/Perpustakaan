<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\peminjaman;
use App\Models\pengaturan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class BukuController extends Controller
{
    public function index(Request $request)
    {
    // Ambil input search dari URL
    $search = $request->query('search');

    // Mulai query buku
    $queryBuku = Buku::query();

    // Jika ada input search, filter berdasarkan judul atau penulis
    if ($search) {
        $queryBuku->where('judul_buku', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%')
                  ->orWhere('kode_buku', 'like', '%' . $search . '%');
    }
    return view('buku.index', [
            "title" => "Daftar Buku",
            "page_title" => "Daftar Buku",
         "buku" => $queryBuku->get(), 
         "pengaturan" => pengaturan::first(),

        ]);
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'kode_buku'    => 'required|unique:buku,kode_buku',
            'judul_buku'   => 'required',
            'penulis'      => 'required',
            'sinopsis'     => 'nullable',
            'tahun_terbit' => 'required|date',
            'stock_buku'   => 'required|integer|min:0',
            'cover_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar 
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('images', 'public');
        }

        Buku::create($validated);

        return redirect('/buku')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', ["buku" => $buku]);
    }


public function update(Request $request, Buku $buku)
{
    $validated = $request->validate([
        'kode_buku'    => 'required|unique:buku,kode_buku,' . $buku->id,
        'judul_buku'   => 'required',
        'penulis'      => 'required',
        'tahun_terbit' => 'required',
        'sinopsis'     => 'nullable',
        'stock_buku'   => 'required|integer|min:0',
        'cover_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('cover_image')) {
        if ($buku->cover_image && Storage::disk('public')->exists($buku->cover_image)) {
            Storage::disk('public')->delete($buku->cover_image);
        }

        $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
    }

    $buku->update($validated);

    return redirect('/buku')->with('success', 'Data berhasil diupdate');
}

    public function destroy(Buku $buku)
    {

        if ($buku->cover_image && Storage::disk('public')->exists($buku->cover_image)) {
            Storage::disk('public')->delete($buku->cover_image);
        }
        
        if(peminjaman::where('buku_id', $buku->id)->where('status', 'dipinjam')->count()) {
            return back()->with('error', 'Buku ini sedang dipinjam, tidak dapat dihapus.');
        }
        $buku->delete($buku->id);

        return redirect('/buku')->with('success', 'Data berhasil dihapus');
    }
}
