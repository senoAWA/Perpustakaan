<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $guarded = [];

    public function peminjaman()
    {
        return $this->belongsTo(peminjaman::class, 'peminjaman_id');
    }
}
