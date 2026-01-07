<?php

namespace App\Http\Controllers;

use App\Models\ForumThread;
use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Requests\StoreThreadRequest;
use App\Services\ForumThreadService;

class ForumThreadController extends Controller
{
    /* ======================
     | USER INDEX
     ====================== */
    public function index()
    {
        $threads = ForumThread::with('user')
            ->withCount('comments')
            ->where(function ($q) {
                $q->where('status', 'active') // thread publik aktif
                    ->orWhere('user_id', auth()->id()); // thread milik user tetap bisa dilihat
            })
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
    public function store(StoreThreadRequest $request, ForumThreadService $service)
    {
        $service->create($request->validated(), auth()->id());

        return redirect()->route('threads.index')
            ->with('success', 'Thread berhasil dibuat');
    }

    /* ======================
     | SHOW THREAD
     ====================== */
    public function show($id)
    {
        $thread = ForumThread::with(['comments.replies', 'user'])->findOrFail($id);

        if ($thread->status === 'deleted') {
            abort(404);
        }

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

        Report::where('thread_id', $id)
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Diskusi berhasil dipulihkan.');
    }
}
