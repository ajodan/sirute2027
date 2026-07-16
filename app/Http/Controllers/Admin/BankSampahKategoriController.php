<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BankSampahKategori;

class BankSampahKategoriController extends Controller
{
    public function index()
    {
        $kategoris = BankSampahKategori::latest()->get();
        return view('admin.bank_sampah.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        BankSampahKategori::create($request->all());

        return back()->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    public function update(Request $request, BankSampahKategori $bank_sampah_kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        $bank_sampah_kategori->update($request->all());

        return back()->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    public function destroy(BankSampahKategori $bank_sampah_kategori)
    {
        $bank_sampah_kategori->delete();
        return back()->with('success', 'Kategori sampah dihapus.');
    }
}
