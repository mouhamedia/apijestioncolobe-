<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request) {
        return Message::where('receiver_id', $request->user()->id)
            ->orWhere('sender_id', $request->user()->id)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get();
    }

    public function store(Request $request) {
        $request->validate(['receiver_id' => 'required', 'content' => 'required']);
        $msg = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'content' => $request->content
        ]);
        return response()->json($msg, 201);
    }
}