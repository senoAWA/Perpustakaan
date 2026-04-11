<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'no_telephone',
        'role',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        public function Anggota() {
        // Satu User Satu Anggota
        return $this->hasOne(anggota::class, 'user_id');
    }

    // Relasi User dan Petugas
    public function Petugas() {
        // Satu User Satu Anggota
        return $this->hasOne(petugas::class, 'user_id');
    }

    // Relasi User Dan Kepala Perpus
    public function KepalaPerpus() {
        // Satu User Satu Kepala Perpus
        return $this->hasOne(kepalaperpus::class, 'user_id');
    }

}
