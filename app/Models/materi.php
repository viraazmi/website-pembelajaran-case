<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'guru_id',
        'judul',
        'kelas',
        'deskripsi',
        'total_xp'
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

      // Relasi ke progress semua siswa
    public function progressSiswa()
    {
        return $this->hasMany(SiswaMateriProgress::class, 'materi_id');
    }
}