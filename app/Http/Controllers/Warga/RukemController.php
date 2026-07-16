<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanKematian;
use Illuminate\Support\Facades\Auth;

class RukemController extends Controller
{
    public function index()
    {
        $pengumumans = LaporanKematian::where('status', 'diverifikasi')->latest()->get();
        $myLaporans = LaporanKematian::where('pelapor_id', Auth::id())->latest()->get();
        
        return view('warga.rukem.index', compact('pengumumans', 'myLaporans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_almarhum' => 'required|string|max:255',
            'tanggal_meninggal' => 'required|date',
            'penyebab' => 'nullable|string|max:255',
            'tempat_pemakaman' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string'
        ]);

        LaporanKematian::create([
            'pelapor_id' => Auth::id(),
            'nama_almarhum' => $request->nama_almarhum,
            'tanggal_meninggal' => $request->tanggal_meninggal,
            'penyebab' => $request->penyebab,
            'tempat_pemakaman' => $request->tempat_pemakaman,
            'keterangan' => $request->keterangan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Laporan kematian berhasil dikirim, menunggu verifikasi Admin/RT.');
    }
}
