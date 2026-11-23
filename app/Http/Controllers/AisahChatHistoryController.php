<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class AisahChatHistoryController extends Controller
{
    /**
     * Daftar semua sesi chat (admin view).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $sessions = ChatSession::withCount('messages')
            ->when($search, function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('page_origin', 'like', "%{$search}%")
                  ->orWhere('session_token', 'like', "%{$search}%");
            })
            ->orderByDesc('last_active_at')
            ->paginate(20)
            ->withQueryString();

        return view('aisah-chat.index', compact('sessions', 'search'));
    }

    /**
     * Detail percakapan satu sesi.
     */
    public function show(ChatSession $chatSession)
    {
        $messages = $chatSession->messages()->orderBy('created_at')->get();

        return view('aisah-chat.show', compact('chatSession', 'messages'));
    }

    /**
     * Hapus satu sesi (beserta semua pesannya via cascade).
     */
    public function destroy(ChatSession $chatSession)
    {
        $chatSession->delete();

        return redirect()->route('aisah-chat.index')
            ->with('success', 'Sesi chat berhasil dihapus.');
    }
}
