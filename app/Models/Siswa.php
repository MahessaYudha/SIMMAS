<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'alamat',
        'telepon',
        'kelas',
        'jurusan',
    ];

    // Relasi balik ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke magang
    public function magang()
    {
        return $this->hasMany(Magang::class);
    }

    // Relasi ke logbook
    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }
}
