<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = \App\Models\Pembayaran::with(['user', 'tagihan.jenisIuran', 'tagihan.periode'])->latest()->paginate(20);
        
        // Form select options
        $users = \App\Models\User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->get();
        $tagihans = \App\Models\Tagihan::with(['periode', 'jenisIuran'])->where('status', 'belum_dibayar')->get();
        
        return view('bendahara.pembayaran.index', compact('pembayarans', 'users', 'tagihans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tagihan_id' => 'required|exists:tagihans,id',
            'metode_pembayaran' => 'required|in:transfer,tunai',
            'keterangan' => 'nullable',
        ]);

        $tagihan = \App\Models\Tagihan::find($request->tagihan_id);
        
        $pembayaran = \App\Models\Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'user_id' => $tagihan->user_id,
            'jenis_iuran_id' => $tagihan->jenis_iuran_id,
            'periode_id' => $tagihan->periode_id,
            'jumlah' => $tagihan->nominal,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status' => 'disetujui', // Langsung disetujui karena diinput bendahara
            'catatan' => $validated['keterangan'] ?? 'Diinput manual oleh bendahara',
        ]);

        $tagihan->update(['status' => 'lunas']);

        \App\Models\Transaksi::create([
            'jenis' => 'pemasukan',
            'jumlah' => $tagihan->nominal,
            'keterangan' => 'Pembayaran ' . $tagihan->jenisIuran->nama_iuran . ' - ' . $tagihan->user->fullname,
            'tanggal' => now(),
            'user_id' => auth()->id()
        ]);

        \App\Models\Notifikasi::send(
            $tagihan->user_id,
            'Pembayaran Disetujui',
            "Pembayaran iuran Anda sebesar Rp " . number_format($tagihan->nominal, 0, ',', '.') . " telah diinput dan disetujui oleh Bendahara."
        );

        return back()->with('success', 'Pembayaran berhasil diinput and disetujui');
    }

    public function approve(\App\Models\Pembayaran $pembayaran)
    {
        if ($pembayaran->status == 'pending') {
            $pembayaran->update(['status' => 'disetujui']);
            $pembayaran->tagihan->update(['status' => 'lunas']);

            \App\Models\Transaksi::create([
                'jenis' => 'pemasukan',
                'jumlah' => $pembayaran->jumlah,
                'keterangan' => 'Pembayaran ' . $pembayaran->tagihan->jenisIuran->nama_iuran . ' - ' . $pembayaran->user->fullname,
                'tanggal' => now(),
                'user_id' => auth()->id()
            ]);

            \App\Models\Notifikasi::send(
                $pembayaran->user_id,
                'Pembayaran Disetujui',
                "Pembayaran iuran Anda sebesar Rp " . number_format($pembayaran->jumlah, 0, ',', '.') . " telah diverifikasi dan disetujui."
            );

            return back()->with('success', 'Pembayaran disetujui');
        }
        return back()->with('error', 'Status pembayaran tidak valid');
    }

    public function reject(Request $request, \App\Models\Pembayaran $pembayaran)
    {
        if ($pembayaran->status == 'pending') {
            $pembayaran->update(['status' => 'ditolak', 'catatan' => $request->keterangan ?? 'Ditolak oleh bendahara']);
            $pembayaran->tagihan->update(['status' => 'belum_dibayar']);

            \App\Models\Notifikasi::send(
                $pembayaran->user_id,
                'Pembayaran Ditolak',
                "Pembayaran iuran Anda sebesar Rp " . number_format($pembayaran->jumlah, 0, ',', '.') . " ditolak dengan keterangan: " . ($request->keterangan ?? 'Ditolak oleh bendahara')
            );

            return back()->with('success', 'Pembayaran ditolak');
        }
        return back()->with('error', 'Status pembayaran tidak valid');
    }
}
