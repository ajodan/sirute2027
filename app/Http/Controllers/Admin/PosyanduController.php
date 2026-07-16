<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPosyandu;
use App\Models\PesertaPosyandu;

class PosyanduController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPosyandu::latest()->get();
        return view('admin.posyandu.index', compact('jadwals'));
    }

    public function create()
    {
        return view('admin.posyandu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        JadwalPosyandu::create($request->all());

        return redirect()->route('admin.posyandu.index')->with('success', 'Jadwal Posyandu berhasil ditambahkan.');
    }

    public function show(JadwalPosyandu $posyandu)
    {
        $pesertas = $posyandu->peserta()->get();
        return view('admin.posyandu.show', compact('posyandu', 'pesertas'));
    }

    public function destroy(JadwalPosyandu $posyandu)
    {
        $posyandu->delete();
        return redirect()->route('admin.posyandu.index')->with('success', 'Jadwal dihapus.');
    }

    public function edit(JadwalPosyandu $posyandu)
    {
        return view('admin.posyandu.edit', compact('posyandu'));
    }

    public function update(Request $request, JadwalPosyandu $posyandu)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $posyandu->update($request->all());

        return redirect()->route('admin.posyandu.index')->with('success', 'Jadwal Posyandu berhasil diperbarui.');
    }

    public function storePeserta(Request $request, JadwalPosyandu $posyandu)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'catatan' => 'nullable|string',
        ]);

        $posyandu->peserta()->create($request->all());

        return back()->with('success', 'Data peserta/balita ditambahkan.');
    }

    public function destroyPeserta(PesertaPosyandu $peserta)
    {
        $peserta->delete();
        return back()->with('success', 'Data peserta dihapus.');
    }

    public function updatePeserta(Request $request, PesertaPosyandu $peserta)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'catatan' => 'nullable|string',
        ]);

        $peserta->update($request->only([
            'nama_anak', 'nama_ibu', 'berat_badan', 'tinggi_badan', 'catatan'
        ]));

        return back()->with('success', 'Data hasil posyandu peserta berhasil diperbarui.');
    }
}
