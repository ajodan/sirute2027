<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Chat;

class ChatController extends Controller
{
    public function index()
    {
        $pengurus = User::whereIn('role_id', [1, 2, 3])
            ->orderBy('role_id')
            ->get();
            
        return view('chat.wa-index', compact('pengurus'));
    }

    public function fetchUsers()
    {
        // Get all users except the authenticated user
        $users = User::where('id', '!=', auth()->id())
            ->orderBy('fullname')
            ->get();
            
        return response()->json($users);
    }

    public function fetchMessages($userId)
    {
        $messages = Chat::where(function ($q) use ($userId) {
                $q->where('sender_id', auth()->id())
                  ->where('receiver_id', $userId);
            })->orWhere(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->where('receiver_id', auth()->id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark as read
        Chat::where('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'pesan' => 'required|string'
        ]);

        $message = Chat::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'pesan' => $request->pesan,
            'is_read' => false
        ]);

        return response()->json($message);
    }
}
