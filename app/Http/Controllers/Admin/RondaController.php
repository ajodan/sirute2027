<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalRonda;
use App\Models\PetugasRonda;
use App\Models\User;

class RondaController extends Controller
{
    public function index()
    {
        $jadwals = JadwalRonda::latest()->get();
        return view('admin.ronda.index', compact('jadwals'));
    }

    public function create()
    {
        return view('admin.ronda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        JadwalRonda::create($request->all());

        return redirect()->route('admin.ronda.index')->with('success', 'Jadwal Ronda berhasil ditambahkan.');
    }

    public function show(JadwalRonda $ronda)
    {
        $petugas = $ronda->petugas()->with('user')->get();
        $wargas = User::whereIn('role_id', [2, 3, 4])
            ->where('status_aktif', 'aktif')
            ->whereHas('wargaDetail', function($q) {
                $q->where('status_warga', 'aktif');
            })
            ->orderBy('fullname')
            ->get();
        return view('admin.ronda.show', compact('ronda', 'petugas', 'wargas'));
    }

    public function destroy(JadwalRonda $ronda)
    {
        $ronda->delete();
        return redirect()->route('admin.ronda.index')->with('success', 'Jadwal dihapus.');
    }

    public function edit(JadwalRonda $ronda)
    {
        return view('admin.ronda.edit', compact('ronda'));
    }

    public function update(Request $request, JadwalRonda $ronda)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $ronda->update($request->all());

        return redirect()->route('admin.ronda.index')->with('success', 'Jadwal Ronda berhasil diperbarui.');
    }

    public function storePetugas(Request $request, JadwalRonda $ronda)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Cegah duplikasi
        if ($ronda->petugas()->where('user_id', $request->user_id)->exists()) {
            return back()->with('error', 'Warga ini sudah ada di jadwal ronda tersebut.');
        }

        $ronda->petugas()->create([
            'user_id' => $request->user_id
        ]);

        return back()->with('success', 'Petugas ditambahkan.');
    }

    public function updatePetugasStatus(Request $request, PetugasRonda $petugas)
    {
        $request->validate([
            'status_kehadiran' => 'required|in:hadir,absen,izin'
        ]);

        $petugas->update(['status_kehadiran' => $request->status_kehadiran]);
        return back()->with('success', 'Status kehadiran diperbarui.');
    }

    public function destroyPetugas(PetugasRonda $petugas)
    {
        $petugas->delete();
        return back()->with('success', 'Petugas dihapus.');
    }
}
