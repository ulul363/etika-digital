<?php

namespace App\Http\Controllers;

use App\Events\NewCommentEvent;
use App\Models\ForumComment;
use Illuminate\Http\Request;

class ForumCommentController extends Controller
{
    public function store(Request $request, $threadId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $comment = ForumComment::create([
            'thread_id' => $threadId,
            'user_id' => auth()->id(),
            'content' => $request->message,
            'is_anonymous' => false, // sesuaikan jika ada checkbox
        ]);

        // 🔥 Trigger realtime event
        event(new NewCommentEvent($comment));

        return back();
    }

    public function destroy($id)
    {
        $comment = ForumComment::findOrFail($id);

        if (!auth()->user()->isAdmin() && auth()->id() !== $comment->user_id) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

}
