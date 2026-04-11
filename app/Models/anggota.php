<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    protected $table = 'anggota';
    protected $guarded = [];

    // Relasi Anggota Dan User
    public function user()
    {
        // Satu Anggota Satu User
        return $this->belongsTo(User::class, 'user_id');
    }

        // Relasi Anggota Dengan Peminjaman Buku
    public function peminjaman_buku() {
        // satu anggota bisa pinjam lebih dari 1
        return $this->hasMany(peminjaman::class);
    }

    public function notif() {
        // satu anggota bisa punya banyak notif
        return $this->hasMany(notif::class, 'anggota_id');
    }
}
