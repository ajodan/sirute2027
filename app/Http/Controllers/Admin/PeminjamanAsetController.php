<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanAset;

class PeminjamanAsetController extends Controller
{
    public function index()
    {
        $peminjaman = PeminjamanAset::with(['user', 'aset'])
            ->latest()
            ->paginate(15);
            
        return view('admin.peminjaman_aset.index', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak,dikembalikan'
        ]);

        $peminjaman = PeminjamanAset::findOrFail($id);
        
        // Cek stok jika mengubah status menjadi disetujui
        if ($request->status == 'disetujui' && $peminjaman->status != 'disetujui') {
            if ($peminjaman->jumlah_pinjam > $peminjaman->aset->stok_tersedia()) {
                return back()->with('error', 'Gagal menyetujui. Jumlah peminjaman (' . $peminjaman->jumlah_pinjam . ') melebihi sisa stok yang tersedia saat ini (' . $peminjaman->aset->stok_tersedia() . ').');
            }
        }

        $peminjaman->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }
}
