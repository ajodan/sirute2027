<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        // Mark all as read
        \App\Models\Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('notifikasi.index', compact('notifikasis'));
    }

    public function markAllRead()
    {
        \App\Models\Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
