<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenarikanBankSampah;

class PenarikanBankSampahController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = PenarikanBankSampah::with('user.wargaDetail')->latest();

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

        $penarikans = $query->get();
        return view('admin.bank_sampah.penarikan.index', compact('penarikans', 'rtFilter', 'userRt'));
    }

    public function update(Request $request, PenarikanBankSampah $penarikan)
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string'
        ]);

        $penarikan->update([
            'status' => $request->status,
            'catatan' => $request->catatan
        ]);

        return back()->with('success', 'Status penarikan saldo berhasil diperbarui.');
    }
}
