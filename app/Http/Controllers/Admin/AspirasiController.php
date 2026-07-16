<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index()
    {
        $aspirasis = \App\Models\Aspirasi::with('user.wargaDetail')
            ->latest()
            ->paginate(15);
        return view('admin.aspirasi.index', compact('aspirasis'));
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
