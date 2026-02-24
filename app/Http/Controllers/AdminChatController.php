<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminChatController extends Controller
{
    public function index()
    {
        $chats = Chat::with(['user', 'messages' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(1);
        }])
        ->get()
        ->sortByDesc(function ($chat) {
            return $chat->messages->first()?->created_at ?? now()->subYears(10);
        });

        return view('admin.chat.index', compact('chats'));
    }

    public function show($userId)
    {
        $user = User::findOrFail($userId);
        $chat = Chat::where('user_id', $userId)->first();

        $messages = Message::forUser($userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->reverse();

        // Mark admin messages as read when viewing
        Message::forUser($userId)
            ->fromUser()
            ->unread()
            ->update(['is_read' => true]);

        return view('admin.chat.show', compact('user', 'messages', 'chat'));
    }

    public function sendMessage(Request $request, $chatId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $chat = Chat::findOrFail($chatId);

        Message::create([
            'chat_id' => $chatId,
            'user_id' => $chat->user_id,
            'message' => $request->message,
            'sender_type' => 'admin',
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim');
    }

    public function getUnreadCount(): JsonResponse
    {
        $count = Message::fromUser()->unread()->count();

        return response()->json(['count' => $count]);
    }

    public function closeChat($chatId): JsonResponse
    {
        $chat = Chat::findOrFail($chatId);
        $chat->update(['status' => 'closed']);

        return response()->json(['success' => true]);
    }
}
