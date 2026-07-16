<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $guarded = [];

    use HasFactory;

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanAset::class);
    }

    public function stok_tersedia()
    {
        $dipinjam = $this->peminjaman()->where('status', 'disetujui')->sum('jumlah_pinjam');
        return $this->jumlah - $dipinjam;
    }
}
