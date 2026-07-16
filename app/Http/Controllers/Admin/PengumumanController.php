<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = \App\Models\Pengumuman::latest()->paginate(10);
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'tanggal_publish' => 'required|date',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
        ]);

        \App\Models\Pengumuman::create([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'tanggal_publish' => $request->tanggal_publish,
            'prioritas' => $request->prioritas,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan');
    }

    public function update(Request $request, \App\Models\Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'tanggal_publish' => 'required|date',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
        ]);

        $pengumuman->update($request->only('judul', 'konten', 'tanggal_publish', 'prioritas'));
        return back()->with('success', 'Pengumuman berhasil diupdate');
    }

    public function destroy(\App\Models\Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus');
    }
}
