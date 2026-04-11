<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class notif extends Model
{
    protected $table = 'notif';
    protected $guarded = [];

    // Relasi Notif Dengan Anggota
    public function anggota() {
        // satu notif hanya untuk satu anggota
        return $this->belongsTo(anggota::class, 'anggota_id');
    }
}   
