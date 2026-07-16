<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankSampahKategori extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function setorans()
    {
        return $this->hasMany(BankSampah::class, 'kategori_id');
    }
}
