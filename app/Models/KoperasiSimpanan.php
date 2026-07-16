<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoperasiSimpanan extends Model
{
    use HasFactory;

    protected $table = 'koperasi_simpanans';
    protected $guarded = [];

    public function anggota()
    {
        return $this->belongsTo(KoperasiAnggota::class, 'anggota_id');
    }
}
