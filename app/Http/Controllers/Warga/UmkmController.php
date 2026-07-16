<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::where('user_id', auth()->id())->latest()->get();
        return view('warga.umkm.index', compact('umkms'));
    }

    public function create()
    {
        return view('warga.umkm.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'no_wa' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('foto');
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending'; // Default to pending until admin approves

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('umkm', 'public');
        }

        Umkm::create($data);

        return redirect()->route('warga.umkm.index')->with('success', 'Usaha berhasil didaftarkan dan menunggu persetujuan Admin.');
    }

    public function edit(Umkm $umkm)
    {
        if ($umkm->user_id !== auth()->id()) abort(403);
        
        return view('warga.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        if ($umkm->user_id !== auth()->id()) abort(403);

        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'no_wa' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            if ($umkm->foto) Storage::disk('public')->delete($umkm->foto);
            $data['foto'] = $request->file('foto')->store('umkm', 'public');
        }

        $umkm->update($data);

        return redirect()->route('warga.umkm.index')->with('success', 'Data usaha berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        if ($umkm->user_id !== auth()->id()) abort(403);

        if ($umkm->foto) Storage::disk('public')->delete($umkm->foto);
        $umkm->delete();

        return redirect()->route('warga.umkm.index')->with('success', 'Usaha berhasil dihapus.');
    }
}
