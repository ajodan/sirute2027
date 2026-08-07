<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    use HasFactory, \App\Traits\LogsActivity;

    protected $guarded = [];

    public function wargaDetails()
    {
        return $this->hasMany(WargaDetail::class, 'pendidikan_id');
    }
}
