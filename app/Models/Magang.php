<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model {
    use HasFactory;
    protected $fillable = ['siswa_id','guru_id','dudi_id','tanggal_mulai','tanggal_selesai','status','nilai_akhir'];
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function guru() { return $this->belongsTo(Guru::class); }
    public function dudi() { return $this->belongsTo(Dudi::class); }
    public function logbooks() { return $this->hasMany(Logbook::class); }
}
