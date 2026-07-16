<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tagihan;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function store(Request $request, Tagihan $tagihan)
    {
        // Pastikan tagihan ini milik user yang sedang login
        if ($tagihan->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Pastikan belum ada pembayaran pending untuk tagihan ini
        $existingPending = Pembayaran::where('tagihan_id', $tagihan->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return back()->with('error', 'Anda sudah mengunggah bukti pembayaran. Silakan tunggu verifikasi.');
        }

        $request->validate([
            'bukti_file' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'metode_pembayaran' => 'required|in:transfer,tunai',
        ]);

        $path = $request->file('bukti_file')->store('bukti_pembayaran', 'public');

        Pembayaran::create([
            'user_id' => auth()->id(),
            'tagihan_id' => $tagihan->id,
            'jenis_iuran_id' => $tagihan->jenis_iuran_id,
            'periode_id' => $tagihan->periode_id,
            'jumlah' => $tagihan->nominal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_file' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi.');
    }
}
