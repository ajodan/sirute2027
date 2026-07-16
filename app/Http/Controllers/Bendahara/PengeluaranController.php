<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluarans = \App\Models\Pengeluaran::with('user')->latest()->paginate(20);
        return view('bendahara.pengeluaran.index', compact('pengeluarans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable',
            'nominal' => 'required|numeric|min:0',
            'tanggal_pengeluaran' => 'required|date',
        ]);
        $buktiPath = null;
        if ($request->hasFile('bukti_nota')) {
            $path = $request->file('bukti_nota')->store('pengeluaran', 'public');
            $buktiPath = $path;
        }

        $deskripsiLengkap = $validated['judul'];
        if (!empty($validated['deskripsi'])) {
            $deskripsiLengkap .= ' - ' . $validated['deskripsi'];
        }

        $pengeluaran = \App\Models\Pengeluaran::create([
            'deskripsi' => $deskripsiLengkap,
            'jumlah' => $validated['nominal'],
            'tanggal' => $validated['tanggal_pengeluaran'],
            'input_by' => auth()->id(),
            'bukti_file' => $buktiPath
        ]);

        \App\Models\Transaksi::create([
            'jenis' => 'pengeluaran',
            'jumlah' => $pengeluaran->jumlah,
            'keterangan' => 'Pengeluaran: ' . $pengeluaran->deskripsi,
            'tanggal' => $pengeluaran->tanggal,
            'user_id' => auth()->id()
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat');
    }

    public function destroy(\App\Models\Pengeluaran $pengeluaran)
    {
        \App\Models\Transaksi::where('keterangan', 'Pengeluaran: ' . $pengeluaran->deskripsi)
            ->where('jumlah', $pengeluaran->jumlah)
            ->delete();

        $pengeluaran->delete();
        return back()->with('success', 'Catatan pengeluaran berhasil dihapus');
    }
}
