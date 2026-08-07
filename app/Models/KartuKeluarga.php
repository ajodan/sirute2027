<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory, \App\Traits\LogsActivity;

    protected $guarded = [];

    public function wargaDetails()
    {
        return $this->hasMany(WargaDetail::class, 'kartu_keluarga_id');
    }

    public function kepalaKeluargaUser()
    {
        return $this->belongsTo(User::class, 'kepala_keluarga_user_id');
    }

    public function dokumenWargas()
    {
        return $this->hasMany(DokumenWarga::class, 'kartu_keluarga_id');
    }
}
