<?php

namespace App\Http\Controllers\Chatify;

use Chatify\Http\Controllers\MessagesController as BaseMessagesController;
use App\Models\User;
use App\Services\BeamsService;
use Illuminate\Http\Request;

class MessagesController extends BaseMessagesController
{
    /**
     * Override method send() untuk menambahkan push notification
     */
    public function send(Request $request)
    {
        // Panggil method asli Chatify
        $response = parent::send($request);

        // Ambil data pesan dari response
        $data = json_decode($response->getContent());

        if (isset($data->message->receiver_id)) {
            // Ambil receiver user
            $receiverId = $data->message->receiver_id;
            $receiver = User::find($receiverId);

            if ($receiver) {
                // Kirim push notification ke interest khusus user
                BeamsService::send(
                    ['chat-message-' . $receiver->id],
                    'Pesan Baru dari ' . auth()->user()->name,
                    $data->message->body ?? 'Anda mendapat pesan baru'
                );
            }
        }

        return $response;
    }

    /**
     * Ambil daftar user sesuai role
     */
    public function fetchUsers()
    {
        $user = auth()->user();
        if (!$user)
            return response()->json([]);

        if ($user->role === 'admin') {
            return User::where('id', '!=', $user->id)->get();
        }

        if ($user->role === 'user') {
            return User::where('role', 'konsultan')->get();
        }

        if ($user->role === 'konsultan') {
            return User::where('role', 'user')->get();
        }

        return response()->json([]);
    }
}
