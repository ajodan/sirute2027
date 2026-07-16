<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index()
    {
        $aspirasis = \App\Models\Aspirasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('warga.aspirasi.index', compact('aspirasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);

        \App\Models\Aspirasi::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.aspirasi.index')->with('success', 'Aspirasi / laporan berhasil dikirim.');
    }
}
