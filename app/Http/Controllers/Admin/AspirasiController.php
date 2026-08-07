<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = \App\Models\Aspirasi::with('user.wargaDetail')->latest();

        if (in_array(auth()->user()->role_id, [3, 4]) && $userRt) {
            $query->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $aspirasis = $query->paginate(15);
        return view('admin.aspirasi.index', compact('aspirasis', 'rtFilter', 'userRt'));
    }

    public function update(Request $request, \App\Models\Aspirasi $aspirasi)
    {
        $request->validate([
            'status' => 'required|in:pending,ditanggapi,selesai',
            'tanggapan' => 'required|string',
        ]);

        $aspirasi->update([
            'status' => $request->status,
            'tanggapan' => $request->tanggapan,
        ]);

        \App\Models\Notifikasi::send(
            $aspirasi->user_id,
            'Aspirasi Ditanggapi',
            "Aspirasi / laporan Anda: \"{$aspirasi->judul}\" telah ditanggapi oleh Ketua RT dengan status: " . strtoupper($request->status)
        );

        return redirect()->route('admin.aspirasi.index')->with('success', 'Aspirasi warga berhasil ditanggapi.');
    }
}
