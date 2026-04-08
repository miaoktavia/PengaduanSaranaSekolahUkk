<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    // 1. Buka gembok untuk kolom-kolom ini
    protected $fillable = [
        'user_id', 
        'kategori_id', 
        'lokasi', 
        'ket',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 2. Relasi ke tabel Kategori (agar di dashboard bisa baca nama kategori)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function tanggapan()
    {
        // Relasi 1 laporan punya 1 tanggapan/status
        return $this->hasOne(Aspirasi::class, 'input_aspirasi_id');
    }
}