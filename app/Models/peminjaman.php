<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $guarded = [];

    // Relasi Peminjaman Dengan Buku
    public function buku() {
        // satu peminjaman hanya untuk satu buku
        return $this->belongsTo(buku::class);
    }

    // Relasi Peminjaman Dengan Anggota
    public function anggota() {
        // satu peminjaman hanya untuk satu anggota
        return $this->belongsTo(anggota::class);
    }

    // Relasi Peminjaman Dengan Petugas
    public function petugas() {
        // satu peminjaman hanya untuk satu petugas (bisa null)
        return $this->belongsTo(petugas::class);
    }
        public function pengembalian()
    {
        return $this->hasOne(pengembalian::class, 'peminjaman_id');
    }
}
