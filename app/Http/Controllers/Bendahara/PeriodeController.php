<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = \App\Models\Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        return view('bendahara.periode.index', compact('periodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2099',
            'status' => 'required|in:aktif,tutup',
        ]);

        // Cek unik
        $exists = \App\Models\Periode::where('bulan', $request->bulan)->where('tahun', $request->tahun)->exists();
        if ($exists) {
            return back()->with('error', 'Periode untuk bulan dan tahun tersebut sudah ada');
        }

        \App\Models\Periode::create($validated);
        return back()->with('success', 'Periode berhasil ditambahkan');
    }

    public function update(Request $request, \App\Models\Periode $periode)
    {
        $validated = $request->validate([
            'status' => 'required|in:aktif,tutup',
        ]);

        $periode->update($validated);
        return back()->with('success', 'Status periode berhasil diupdate');
    }
}
