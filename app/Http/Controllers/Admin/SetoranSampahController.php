<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BankSampah;
use App\Models\BankSampahKategori;
use App\Models\User;

class SetoranSampahController extends Controller
{
    public function index()
    {
        $setorans = BankSampah::with(['user', 'kategori'])->latest()->get();
        return view('admin.bank_sampah.setoran.index', compact('setorans'));
    }

    public function create()
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $wargas = User::where('role_id', 4)->get();
        $kategoris = BankSampahKategori::all();
        return view('admin.bank_sampah.setoran.create', compact('wargas', 'kategoris'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kategori_id' => 'required|exists:bank_sampah_kategoris,id',
            'berat' => 'required|numeric|min:0.1',
        ]);

        $kategori = BankSampahKategori::findOrFail($request->kategori_id);
        $nilai_uang = $request->berat * $kategori->harga_per_kg;

        BankSampah::create([
            'user_id' => $request->user_id,
            'kategori_id' => $request->kategori_id,
            'jenis_sampah' => $kategori->nama_kategori,
            'berat' => $request->berat,
            'status' => 'disetujui',
            'tanggal' => now(),
            'nilai_uang' => $nilai_uang
        ]);

        return redirect()->route('admin.setoran.index')->with('success', 'Setoran sampah berhasil dicatat.');
    }

    public function edit(BankSampah $setoran)
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $kategoris = BankSampahKategori::all();
        return view('admin.bank_sampah.setoran.edit', compact('setoran', 'kategoris'));
    }

    public function update(Request $request, BankSampah $setoran)
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak',
            'berat' => 'required|numeric|min:0.1',
        ]);

        $nilai_uang = $setoran->nilai_uang;
        
        if ($request->status == 'disetujui' && $setoran->kategori) {
            $nilai_uang = $request->berat * $setoran->kategori->harga_per_kg;
        } elseif ($request->status == 'ditolak') {
            $nilai_uang = 0;
        }

        $setoran->update([
            'status' => $request->status,
            'berat' => $request->berat,
            'nilai_uang' => $nilai_uang
        ]);

        return redirect()->route('admin.setoran.index')->with('success', 'Setoran sampah berhasil diverifikasi.');
    }

    public function destroy(BankSampah $setoran)
    {
        abort_if(auth()->user()->role_id == 3, 403, 'Akses ditolak.');
        $setoran->delete();
        return back()->with('success', 'Setoran sampah dihapus.');
    }
}
