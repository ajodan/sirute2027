<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenarikanBankSampah;

class PenarikanBankSampahController extends Controller
{
    public function index()
    {
        $penarikans = PenarikanBankSampah::with('user')->latest()->get();
        return view('admin.bank_sampah.penarikan.index', compact('penarikans'));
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
