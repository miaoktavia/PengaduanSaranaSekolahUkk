<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang boleh diisi secara massal (Mass Assignable)
     */
    protected $fillable = [
        'nis',      // Tambahkan ini agar NIS bisa masuk ke database
        'kelas',    // Tambahkan ini agar Kelas bisa masuk ke database
        'password',
        'role',     // Tambahkan ini agar Role (admin/siswa) bisa masuk
    ];

    /**
     * Atribut yang disembunyikan saat data ditampilkan (keamanan)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi: Satu user bisa punya banyak input aspirasi
    public function inputAspirasis()
    {
        return $this->hasMany(InputAspirasi::class);
    }
}