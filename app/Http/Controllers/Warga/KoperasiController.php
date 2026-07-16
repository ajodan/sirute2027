<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KoperasiAnggota;
use App\Models\KoperasiSimpanan;
use App\Models\KoperasiPinjaman;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class KoperasiController extends Controller
{
    public function index()
    {
        $anggota = KoperasiAnggota::where('user_id', Auth::id())->first();
        $bunga_persen = Setting::where('setting_key', 'koperasi_bunga_persen')->value('setting_value') ?? 2.0;
        return view('warga.koperasi.index', compact('anggota', 'bunga_persen'));
    }

    public function daftar(Request $request)
    {
        KoperasiAnggota::firstOrCreate([
            'user_id' => Auth::id()
        ], [
            'tanggal_bergabung' => now(),
            'status' => 'aktif'
        ]);

        return back()->with('success', 'Berhasil mendaftar sebagai anggota koperasi.');
    }

    public function pinjamanStore(Request $request)
    {
        $request->validate([
            'jumlah_pinjaman' => 'required|numeric|min:50000',
            'tenor_bulan' => 'required|integer|min:1|max:60',
        ]);

        $anggota = KoperasiAnggota::where('user_id', Auth::id())->firstOrFail();
        
        $bunga_persen = Setting::where('setting_key', 'koperasi_bunga_persen')->value('setting_value') ?? 2.0; 
        $pokok = $request->jumlah_pinjaman;
        $total_bunga = $pokok * ($bunga_persen / 100) * $request->tenor_bulan;
        $total_kembali = $pokok + $total_bunga;
        $cicilan_per_bulan = $total_kembali / $request->tenor_bulan;

        KoperasiPinjaman::create([
            'anggota_id' => $anggota->id,
            'jumlah_pinjaman' => $pokok,
            'tenor_bulan' => $request->tenor_bulan,
            'bunga_persen' => $bunga_persen,
            'total_kembali' => $total_kembali,
            'cicilan_per_bulan' => $cicilan_per_bulan,
            'tanggal_pengajuan' => now(),
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan pinjaman berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function cicilanStore(Request $request)
    {
        $request->validate([
            'pinjaman_id' => 'required|exists:koperasi_pinjamans,id',
            'nominal' => 'required|numeric|min:1000',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pinjaman = KoperasiPinjaman::where('id', $request->pinjaman_id)
            ->whereHas('anggota', function($q) {
                $q->where('user_id', Auth::id());
            })->firstOrFail();

        if ($pinjaman->status !== 'disetujui') {
            return back()->with('error', 'Pinjaman ini tidak dalam status aktif/berjalan.');
        }

        $path = $request->file('bukti_pembayaran')->store('koperasi/cicilan', 'public');

        \App\Models\KoperasiCicilan::create([
            'pinjaman_id' => $pinjaman->id,
            'nominal' => $request->nominal,
            'bukti_pembayaran' => $path,
            'tanggal_pembayaran' => now(),
            'status' => 'pending'
        ]);

        return back()->with('success', 'Bukti pembayaran cicilan berhasil diunggah. Menunggu verifikasi admin.');
    }
}
