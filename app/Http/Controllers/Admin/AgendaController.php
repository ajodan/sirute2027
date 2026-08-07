<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;

        $query = \App\Models\Agenda::query();

        if ($user->role_id == 3 && $userRt) {
            $query->where(function($q) use ($userRt) {
                $q->whereNull('rt_target')
                  ->orWhere('rt_target', 'Semua RT')
                  ->orWhere('rt_target', $userRt);
            });
        }

        $agendas = $query->orderBy('tanggal_mulai', 'desc')->paginate(10);
        return view('admin.agenda.index', compact('agendas', 'userRt'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'Semua RT';

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
        ]);

        \App\Models\Agenda::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi' => $request->lokasi,
            'user_id' => auth()->id(),
            'rt_target' => $user->role_id == 3 ? $userRt : ($request->rt_target ?? 'Semua RT'),
        ]);

        return back()->with('success', 'Agenda kegiatan berhasil ditambahkan');
    }

    public function update(Request $request, \App\Models\Agenda $agenda)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $agenda->update($request->only('judul', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'lokasi'));
        return back()->with('success', 'Agenda kegiatan berhasil diupdate');
    }

    public function destroy(\App\Models\Agenda $agenda)
    {
        $agenda->delete();
        return back()->with('success', 'Agenda kegiatan berhasil dihapus');
    }
}
