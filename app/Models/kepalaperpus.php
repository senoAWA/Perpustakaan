<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kepalaperpus extends Model
{
    protected $table = 'kepalaperpus';
    protected $guarded = [];

    // Relasi Kepala Dan User
    public function user()
    {
        // Satu Kepala Hanya Punya Satu User
        return $this->belongsTo(User::class, 'user_id');
    }
}
