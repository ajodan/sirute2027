<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoperasiAnggota extends Model
{
    use HasFactory;

    protected $table = 'koperasi_anggotas';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function simpanans()
    {
        return $this->hasMany(KoperasiSimpanan::class, 'anggota_id');
    }

    public function pinjamans()
    {
        return $this->hasMany(KoperasiPinjaman::class, 'anggota_id');
    }
    
    public function getSaldoSimpananAttribute()
    {
        return $this->simpanans()->sum('jumlah');
    }
}
