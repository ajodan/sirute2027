<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index()
    {
        $surats = \App\Models\SuratPengajuan::with('user.wargaDetail')
            ->latest()
            ->paginate(15);
        return view('admin.surat.index', compact('surats'));
    }

    public function update(Request $request, \App\Models\SuratPengajuan $surat)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'nomor_surat' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $surat->update([
            'status' => $request->status,
            'nomor_surat' => $request->nomor_surat,
            'keterangan' => $request->keterangan,
        ]);

        \App\Models\Notifikasi::send(
            $surat->user_id,
            'Pengajuan Surat Diupdate',
            "Pengajuan Surat {$surat->jenis_surat} Anda saat ini berstatus: " . strtoupper($request->status) . ($request->keterangan ? ". Catatan: {$request->keterangan}" : "")
        );

        return redirect()->route('admin.surat.index')->with('success', 'Pengajuan surat berhasil diupdate.');
    }
}
