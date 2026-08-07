<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KoperasiAnggota;
use App\Models\KoperasiSimpanan;
use App\Models\KoperasiPinjaman;
use App\Models\Setting;

class KoperasiController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $queryAnggota = KoperasiAnggota::with('user.wargaDetail');
        $queryPinjaman = KoperasiPinjaman::with('anggota.user.wargaDetail')->latest();
        $queryCicilan = \App\Models\KoperasiCicilan::with('pinjaman.anggota.user.wargaDetail')->latest();

        if (in_array(auth()->user()->role_id, [3, 4]) && $userRt) {
            $queryAnggota->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $queryPinjaman->whereHas('anggota.user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $queryCicilan->whereHas('pinjaman.anggota.user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $queryAnggota->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
            $queryPinjaman->whereHas('anggota.user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
            $queryCicilan->whereHas('pinjaman.anggota.user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $anggotas = $queryAnggota->get();
        $pinjamans = $queryPinjaman->get();
        $cicilans = $queryCicilan->get();
        $bunga_persen = Setting::where('setting_key', 'koperasi_bunga_persen')->first()->setting_value ?? 2.0;

        return view('admin.koperasi.index', compact('anggotas', 'pinjamans', 'cicilans', 'bunga_persen', 'rtFilter', 'userRt'));
    }

    public function cicilanUpdate(Request $request, \App\Models\KoperasiCicilan $cicilan)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $cicilan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ]);

        // If approved, check if loan is fully paid
        if ($request->status === 'disetujui') {
            $pinjaman = $cicilan->pinjaman;
            if ($pinjaman->sisa_pinjaman() <= 0) {
                $pinjaman->update(['status' => 'lunas']);
            }
        }

        return back()->with('success', 'Status cicilan berhasil diupdate.');
    }

    public function simpananStore(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:koperasi_anggotas,id',
            'jenis' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
        ]);

        KoperasiSimpanan::create($request->all());

        return back()->with('success', 'Setoran simpanan berhasil dicatat.');
    }

    public function pinjamanUpdate(Request $request, KoperasiPinjaman $pinjaman)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak,lunas',
        ]);

        $pinjaman->update(['status' => $request->status]);

        return back()->with('success', 'Status pinjaman berhasil diupdate.');
    }

    public function updateBunga(Request $request)
    {
        $request->validate([
            'bunga_persen' => 'required|numeric|min:0|max:100',
        ]);

        Setting::updateOrCreate(
            ['setting_key' => 'koperasi_bunga_persen'],
            ['setting_value' => $request->bunga_persen]
        );

        return back()->with('success', 'Persentase bunga koperasi berhasil diperbarui.');
    }
}
