<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanKematian;

class RukemController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = LaporanKematian::with('pelapor.wargaDetail')->latest();

        if (in_array(auth()->user()->role_id, [3, 4]) && $userRt) {
            $query->whereHas('pelapor', function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('pelapor', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $laporans = $query->get();
        return view('admin.rukem.index', compact('laporans', 'rtFilter', 'userRt'));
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
            'pelapor_id' => auth()->id(),
            'nama_almarhum' => $request->nama_almarhum,
            'tanggal_meninggal' => $request->tanggal_meninggal,
            'penyebab' => $request->penyebab,
            'tempat_pemakaman' => $request->tempat_pemakaman,
            'keterangan' => $request->keterangan,
            'status' => 'diverifikasi'
        ]);

        return back()->with('success', 'Laporan kematian manual berhasil dibuat dan diumumkan.');
    }

    public function update(Request $request, LaporanKematian $rukem)
    {
        $request->validate([
            'status' => 'required|in:pending,diverifikasi',
        ]);

        $rukem->update(['status' => $request->status]);

        return back()->with('success', 'Status laporan kematian diperbarui.');
    }

    public function destroy(LaporanKematian $rukem)
    {
        $rukem->delete();
        return back()->with('success', 'Laporan kematian dihapus.');
    }
}
