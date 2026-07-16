<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JenisIuranController extends Controller
{
    public function index()
    {
        $jenisIuran = \App\Models\JenisIuran::all();
        return view('bendahara.jenis-iuran.index', compact('jenisIuran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_iuran' => 'required',
            'nominal' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'is_default' => 'required|boolean',
        ]);

        \App\Models\JenisIuran::create($validated);
        return back()->with('success', 'Jenis iuran berhasil ditambahkan');
    }

    public function update(Request $request, \App\Models\JenisIuran $jenisIuran)
    {
        $validated = $request->validate([
            'nama_iuran' => 'required',
            'nominal' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'is_default' => 'required|boolean',
        ]);

        $jenisIuran->update($validated);
        return back()->with('success', 'Jenis iuran berhasil diupdate');
    }

    public function destroy(\App\Models\JenisIuran $jenisIuran)
    {
        $jenisIuran->delete();
        return back()->with('success', 'Jenis iuran berhasil dihapus');
    }
}
