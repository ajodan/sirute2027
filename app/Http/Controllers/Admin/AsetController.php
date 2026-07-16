<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aset;

class AsetController extends Controller
{
    public function index()
    {
        $asets = Aset::latest()->get();
        return view('admin.aset.index', compact('asets'));
    }

    public function create()
    {
        return view('admin.aset.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Aset::create($request->all());

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        return view('admin.aset.edit', compact('aset'));
    }

    public function update(Request $request, Aset $aset)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $aset->update($request->all());

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil dihapus.');
    }
}
