<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, \App\Traits\LogsActivity;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(\App\Models\Role::class);
    }

    public function wargaDetail()
    {
        return $this->hasOne(\App\Models\WargaDetail::class);
    }

    public function logs()
    {
        return $this->hasMany(\App\Models\LogAktivitas::class);
    }

    public function notifikasis()
    {
        return $this->hasMany(\App\Models\Notifikasi::class)->orderBy('created_at', 'desc');
    }

    public function tagihans()
    {
        return $this->hasMany(\App\Models\Tagihan::class);
    }

    public function getPaymentStatusAttribute()
    {
        if ($this->tagihans()->count() === 0) {
            return 'belum_ada';
        }
        $hasUnpaid = $this->tagihans()->whereIn('status', ['belum_dibayar', 'menunggak'])->exists();
        return $hasUnpaid ? 'menunggak' : 'lunas';
    }

    public function pesertaPosyandus()
    {
        return $this->hasMany(\App\Models\PesertaPosyandu::class);
    }
}
