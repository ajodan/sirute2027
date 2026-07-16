<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::with('user')->latest()->get();
        return view('admin.umkm.index', compact('umkms'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $request->validate([
            'status' => 'required|in:pending,aktif,nonaktif'
        ]);

        $umkm->update(['status' => $request->status]);

        return back()->with('success', 'Status UMKM berhasil diperbarui.');
    }
}
