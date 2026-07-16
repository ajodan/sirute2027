<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BankSampah;
use App\Models\BankSampahKategori;
use App\Models\PenarikanBankSampah;
use Illuminate\Support\Facades\Auth;

class SetoranSampahController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $setorans = BankSampah::with('kategori')->where('user_id', $userId)->latest()->get();
        $kategoris = BankSampahKategori::all();
        
        $totalSetoranDisetujui = BankSampah::where('user_id', $userId)->where('status', 'disetujui')->sum('nilai_uang');
        $totalPenarikanDisetujui = PenarikanBankSampah::where('user_id', $userId)->where('status', 'disetujui')->sum('nominal');
        $totalPenarikanPending = PenarikanBankSampah::where('user_id', $userId)->where('status', 'pending')->sum('nominal');
        
        $totalSaldo = $totalSetoranDisetujui - $totalPenarikanDisetujui - $totalPenarikanPending;
        $riwayatPenarikan = PenarikanBankSampah::where('user_id', $userId)->latest()->get();
        
        return view('warga.bank_sampah.index', compact('setorans', 'kategoris', 'totalSaldo', 'riwayatPenarikan', 'totalSetoranDisetujui'));
    }



    public function tarikSaldo(Request $request)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:50000'
        ]);

        $userId = Auth::id();
        $totalSetoranDisetujui = BankSampah::where('user_id', $userId)->where('status', 'disetujui')->sum('nilai_uang');
        $totalPenarikanDisetujui = PenarikanBankSampah::where('user_id', $userId)->where('status', 'disetujui')->sum('nominal');
        $totalPenarikanPending = PenarikanBankSampah::where('user_id', $userId)->where('status', 'pending')->sum('nominal');
        
        $saldoTersedia = $totalSetoranDisetujui - $totalPenarikanDisetujui - $totalPenarikanPending;

        if ($request->nominal > $saldoTersedia) {
            return back()->with('error', 'Nominal penarikan melebihi saldo yang tersedia.');
        }

        PenarikanBankSampah::create([
            'user_id' => $userId,
            'nominal' => $request->nominal,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Permintaan penarikan saldo berhasil dikirim. Menunggu verifikasi admin.');
    }
}
