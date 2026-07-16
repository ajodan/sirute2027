<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetugasRonda extends Model
{
    protected $guarded = [];

    public function jadwal()
    {
        return $this->belongsTo(JadwalRonda::class, 'jadwal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
