<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aset;

class AsetController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = Aset::latest();

        if (in_array(auth()->user()->role_id, [3, 4]) && $userRt) {
            $query->where(function($q) use ($userRt) {
                $q->where('rt', 'Semua RT')
                  ->orWhere('rt', $userRt);
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->where('rt', $rtFilter);
        }

        $asets = $query->get();
        return view('admin.aset.index', compact('asets', 'rtFilter', 'userRt'));
    }

    public function create()
    {
        return view('admin.aset.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
            'rt' => 'nullable|string',
        ]);

        $data = $request->all();
        if (empty($data['rt'])) {
            $data['rt'] = auth()->user()->rt ?? 'Semua RT';
        }

        Aset::create($data);

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        return view('admin.aset.edit', compact('aset'));
    }

    public function update(Request $request, Aset $aset)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
            'rt' => 'nullable|string',
        ]);

        $aset->update($request->all());

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();

        return redirect()->route('admin.aset.index')->with('success', 'Aset RT berhasil dihapus.');
    }
}
