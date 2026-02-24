<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        // Get or create chat for the user
        $chat = Chat::firstOrCreate(
            ['user_id' => Auth::id()],
            ['status' => 'open']
        );

        return redirect()->route('chat.show', $chat);
    }

    public function show(Chat $chat)
    {
        // Ensure user can only access their own chat
        if ($chat->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = $chat->messages()->orderBy('created_at', 'asc')->get();

        return view('chat.show', compact('chat', 'messages'));
    }

    public function sendMessage(Request $request, Chat $chat)
    {
        // Ensure user can only send to their own chat
        if ($chat->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        Message::create([
            'chat_id' => $chat->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'sender_type' => 'user',
        ]);

        return back();
    }
}
