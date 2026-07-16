<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKematian extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }
}
