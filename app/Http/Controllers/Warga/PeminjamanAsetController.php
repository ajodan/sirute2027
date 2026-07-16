<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanAset;
use App\Models\Aset;

class PeminjamanAsetController extends Controller
{
    public function index()
    {
        $peminjaman = PeminjamanAset::with('aset')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
            
        return view('warga.peminjaman_aset.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $aset = Aset::findOrFail($request->aset_id);
        
        if ($request->jumlah_pinjam > $aset->stok_tersedia()) {
            return back()->with('error', 'Jumlah peminjaman melebihi stok yang tersedia saat ini (' . $aset->stok_tersedia() . ').');
        }

        PeminjamanAset::create([
            'user_id' => auth()->id(),
            'aset_id' => $request->aset_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keterangan' => $request->keterangan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Permohonan peminjaman berhasil diajukan dan menunggu persetujuan pengurus.');
    }
}
