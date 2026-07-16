<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\PesertaKegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('warga.kegiatan.index', compact('kegiatans'));
    }

    public function show(Kegiatan $kegiatan)
    {
        $isRSVP = $kegiatan->peserta()->where('user_id', auth()->id())->exists();
        $pesertas = $kegiatan->peserta()->with('user')->get();
        
        return view('warga.kegiatan.show', compact('kegiatan', 'isRSVP', 'pesertas'));
    }

    public function rsvp(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'peran' => 'required|in:peserta,panitia',
        ]);

        if ($kegiatan->peserta()->where('user_id', auth()->id())->exists()) {
            return back()->with('error', 'Anda sudah mendaftar di kegiatan ini.');
        }

        $kegiatan->peserta()->create([
            'user_id' => auth()->id(),
            'peran' => $request->peran,
        ]);

        return back()->with('success', 'Berhasil RSVP.');
    }

    public function batalRsvp(Kegiatan $kegiatan)
    {
        $kegiatan->peserta()->where('user_id', auth()->id())->delete();

        return back()->with('success', 'RSVP dibatalkan.');
    }
}
