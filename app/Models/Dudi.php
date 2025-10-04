<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dudi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'telepon',
        'email',
        'penanggung_jawab',
        'status',
        'kuota'
    ];

    public function magangs()
    {
        return $this->hasMany(Magang::class);
    }
}
