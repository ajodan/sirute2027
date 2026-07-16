<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    public function index()
    {
        $surats = \App\Models\SuratPengajuan::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('warga.surat.index', compact('surats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required|in:domisili,pengantar',
            'keperluan' => 'required|string',
        ]);

        \App\Models\SuratPengajuan::create([
            'user_id' => auth()->id(),
            'jenis_surat' => $request->jenis_surat,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.surat.index')->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function download(\App\Models\SuratPengajuan $surat)
    {
        if ($surat->user_id !== auth()->id()) {
            abort(403);
        }

        if ($surat->status !== 'selesai') {
            return back()->with('error', 'Surat belum selesai diproses.');
        }

        $user = auth()->user();
        $user->load('wargaDetail');
        $namaRt = \App\Models\Setting::where('key', 'nama_rt')->value('value') ?? 'RT 05';

        $pdf = Pdf::loadView('warga.surat.pdf', compact('surat', 'user', 'namaRt'));
        return $pdf->download("Surat_{$surat->jenis_surat}_{$user->fullname}.pdf");
    }
}
