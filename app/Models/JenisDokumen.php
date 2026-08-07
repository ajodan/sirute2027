<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisDokumen extends Model
{
    use HasFactory, \App\Traits\LogsActivity;

    protected $guarded = [];

    public function dokumenWargas()
    {
        return $this->hasMany(DokumenWarga::class, 'jenis_dokumen_id');
    }
}
