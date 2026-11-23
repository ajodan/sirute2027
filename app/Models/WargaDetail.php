<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WargaDetail extends Model
{
    use HasFactory, \App\Traits\LogsActivity;

    protected $guarded = [];

    public function getNamaAttribute()
    {
        return $this->user->fullname ?? '-';
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function statusPerkawinan()
    {
        return $this->belongsTo(StatusPerkawinan::class, 'status_perkawinan_id');
    }

    public function hubunganKeluarga()
    {
        return $this->belongsTo(HubunganKeluarga::class, 'hubungan_keluarga_id');
    }

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class, 'pekerjaan_id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }

    public function statusPenduduk()
    {
        return $this->belongsTo(StatusPenduduk::class, 'status_penduduk_id');
    }
}
