<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPosyandu;
use App\Models\PesertaPosyandu;
use Carbon\Carbon;

class PosyanduController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');
        
        // Fetch upcoming schedules
        $jadwals = JadwalPosyandu::whereDate('tanggal', '>=', $today)
                    ->orderBy('tanggal', 'asc')
                    ->get();

        // Fetch history of current user
        $riwayat = auth()->user()->pesertaPosyandus()->with('jadwal')->get()->sortByDesc(function($peserta) {
            return $peserta->jadwal->tanggal;
        });

        // Get user's registered jadwal IDs to check in view
        $registeredJadwalIds = $riwayat->pluck('jadwal_id')->toArray();

        return view('warga.posyandu.index', compact('jadwals', 'riwayat', 'registeredJadwalIds'));
    }

    public function daftar(Request $request, JadwalPosyandu $posyandu)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
        ]);

        $posyandu->peserta()->create([
            'user_id' => auth()->id(),
            'nama_anak' => $request->nama_anak,
            'nama_ibu' => $request->nama_ibu,
        ]);

        return back()->with('success', 'Berhasil mendaftar ke Jadwal Posyandu.');
    }
}
