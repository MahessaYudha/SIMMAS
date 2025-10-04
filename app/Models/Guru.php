<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model {
    use HasFactory;
    protected $fillable = ['nama','alamat','telepon','user_id','nip','mapel'];
    public function user() { return $this->belongsTo(User::class); }
    public function magang() { return $this->hasMany(Magang::class); }
}
    