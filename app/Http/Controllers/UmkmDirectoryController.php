<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;

class UmkmDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::with('user')->where('status', 'aktif');
        
        if ($request->has('search')) {
            $query->where('nama_usaha', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $umkms = $query->latest()->paginate(12);

        return view('umkm.directory', compact('umkms'));
    }
}
