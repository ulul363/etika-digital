<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use Illuminate\Http\Request;

class ForumCommentController extends Controller
{
    public function store(Request $request, $threadId)
    {
        $request->validate(['message' => 'required|string']);

        ForumComment::create([
            'thread_id' => $threadId,
            'user_id' => auth()->id(),
            'content' => $request->message,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return redirect()
            ->route('threads.show', $threadId)
            ->with('success', 'Komentar berhasil ditambahkan.');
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
