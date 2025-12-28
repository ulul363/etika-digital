<?php

namespace App\Http\Controllers;

use App\Models\ForumThread;
use App\Models\Report;
use Illuminate\Http\Request;

class ForumThreadController extends Controller
{
    /* ======================
     | USER INDEX
     ====================== */
    public function index()
    {
        $threads = ForumThread::with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('forum.thread.index', compact('threads'));
    }

    /* ======================
     | ADMIN INDEX
     ====================== */
    public function adminIndex()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $threads = ForumThread::with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('admin.forum.index', compact('threads'));
    }

    /* ======================
     | CREATE THREAD FORM
     ====================== */
    public function create()
    {
        return view('forum.thread.create');
    }

    /* ======================
     | STORE THREAD
     ====================== */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        ForumThread::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'is_anonymous' => $request->has('is_anonymous'),
            'status' => 'active',
        ]);

        return redirect()
            ->route('threads.index')
            ->with('success', 'Diskusi berhasil dibuat.');
    }

    /* ======================
     | SHOW THREAD
     ====================== */
    public function show($id)
    {
        $thread = ForumThread::with(['comments.replies', 'user'])->findOrFail($id);

        // THREAD DIHAPUS = 404
        if ($thread->status === 'deleted') {
            abort(404);
        }

        // THREAD DIKUNCI → USER NON-ADMIN
        if ($thread->status === 'locked' && !auth()->user()->isAdmin()) {
            return view('forum.thread.reported');
        }

        return view('forum.thread.show', compact('thread'));
    }

    /* ======================
     | DELETE THREAD
     ====================== */
    public function destroy($id)
    {
        $thread = ForumThread::findOrFail($id);

        if (!auth()->user()->isAdmin() && auth()->id() !== $thread->user_id) {
            abort(403);
        }

        $thread->update(['status' => 'deleted']);

        return back()->with('success', 'Diskusi dihapus.');
    }

    /* ======================
     | RESTORE THREAD
     ====================== */
    public function restore($id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $thread = ForumThread::findOrFail($id);

        if ($thread->status !== 'locked') {
            return back()->with('error', 'Thread tidak dalam kondisi terkunci.');
        }

        $thread->update(['status' => 'active']);

        // laporan dianggap tidak valid
        Report::where('thread_id', $id)
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Diskusi berhasil dipulihkan.');
    }
}
