<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoperasiCicilan extends Model
{
    use HasFactory;

    protected $table = 'koperasi_cicilans';
    protected $guarded = [];

    public function pinjaman()
    {
        return $this->belongsTo(KoperasiPinjaman::class, 'pinjaman_id');
    }
}
