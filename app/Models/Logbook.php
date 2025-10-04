<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logbook extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siswa_id',
        'magang_id',
        'tanggal',
        'deskripsi',
        'kegiatan',
        'kendala',
        'dokumentasi',
        'status',
        'catatan_guru',
        'catatan_dudi',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function magang()
    {
        return $this->belongsTo(Magang::class);
    }
}
