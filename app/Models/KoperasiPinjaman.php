<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoperasiPinjaman extends Model
{
    use HasFactory;

    protected $table = 'koperasi_pinjamans';
    protected $guarded = [];

    public function anggota()
    {
        return $this->belongsTo(KoperasiAnggota::class, 'anggota_id');
    }

    public function cicilans()
    {
        return $this->hasMany(KoperasiCicilan::class, 'pinjaman_id');
    }

    public function total_dibayar()
    {
        return $this->cicilans()->where('status', 'disetujui')->sum('nominal');
    }

    public function sisa_pinjaman()
    {
        return $this->total_kembali - $this->total_dibayar();
    }
}
