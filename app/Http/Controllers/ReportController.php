<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ForumThread;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function reportThreadUser(Request $request, $threadId)
    {
        $already = Report::where('thread_id', $threadId)
            ->where('reporter_id', auth()->id())
            ->exists();

        if ($already) {
            return back()->with('error', 'Sudah dilaporkan.');
        }

        Report::create([
            'thread_id' => $threadId,
            'reporter_id' => auth()->id(),
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Diskusi dilaporkan.');
    }

    public function reportThreadAdmin(Request $request, $threadId)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $thread = ForumThread::findOrFail($threadId);

        $thread->update(['status' => 'locked']);

        Report::create([
            'thread_id' => $threadId,
            'reporter_id' => auth()->id(),
            'reason' => $request->reason,
            'status' => 'approved'
        ]);

        return back()->with('success', 'Diskusi dikunci.');
    }
}
