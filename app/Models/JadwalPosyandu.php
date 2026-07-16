<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPosyandu extends Model
{
    protected $guarded = [];

    public function peserta()
    {
        return $this->hasMany(PesertaPosyandu::class, 'jadwal_id');
    }
}
