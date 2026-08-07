<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = \App\Models\Pengeluaran::with('user.wargaDetail')->latest();

        if (in_array(auth()->user()->role_id, [3, 5]) && $userRt) {
            $query->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $pengeluarans = $query->paginate(20);
        return view('bendahara.pengeluaran.index', compact('pengeluarans', 'rtFilter', 'userRt'));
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
