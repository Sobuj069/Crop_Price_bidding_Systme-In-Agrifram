<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Events\MessageSent;
use App\Models\User;


class CommunicationController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Get distinct user conversations (either sender or receiver), latest messages grouped
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->unique(function ($message) use ($userId) {
                // Ensure grouping by the other party
                return $message->sender_id === $userId
                    ? $message->receiver_id
                    : $message->sender_id;
            });

        return view('communication.index', compact('conversations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // Fire event for real-time broadcast (if using Echo + Pusher)
        broadcast(new MessageSent($message))->toOthers();

        return back()->with('success', 'Message sent.');
    }
    
    public function showConversation($userId)
{
    $authId = Auth::id();

    // Mark all unread messages from the other user as read
    Message::where('sender_id', $userId)
        ->where('receiver_id', $authId)
        ->where('is_read', false)
        ->update(['is_read' => true]);

    // Get all messages between the two users
    $messages = Message::where(function ($query) use ($authId, $userId) {
        $query->where('sender_id', $authId)
              ->where('receiver_id', $userId);
    })->orWhere(function ($query) use ($authId, $userId) {
        $query->where('sender_id', $userId)
              ->where('receiver_id', $authId);
    })->orderBy('created_at')->get();

    // Get the receiver user instance
    $receiver = \App\Models\User::findOrFail($userId);

    return view('communication.chat', compact('messages', 'receiver'));
}


//admin massage 
public function adminMessages()
{
    // Get all messages grouped by conversation pairs
    $conversations = Message::with(['sender', 'receiver'])
        ->latest()
        ->get()
        ->unique(function ($message) {
            return collect([$message->sender_id, $message->receiver_id])->sort()->implode('_');
        });

    return view('admin.messages.index', compact('conversations'));
}

    public function adminConversation($user1, $user2)
    {
    $messages = Message::where(function ($query) use ($user1, $user2) {
        $query->where('sender_id', $user1)
              ->where('receiver_id', $user2);
    })->orWhere(function ($query) use ($user1, $user2) {
        $query->where('sender_id', $user2)
              ->where('receiver_id', $user1);
    })->orderBy('created_at')->get();

    $userOne = User::findOrFail($user1);
    $userTwo = User::findOrFail($user2);

    return view('admin.messages.chat', compact('messages', 'userOne', 'userTwo'));
}

}
