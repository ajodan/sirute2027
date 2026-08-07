<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = \App\Models\SuratPengajuan::with('user.wargaDetail')->latest();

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

        $surats = $query->paginate(15);
        return view('admin.surat.index', compact('surats', 'rtFilter', 'userRt'));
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
