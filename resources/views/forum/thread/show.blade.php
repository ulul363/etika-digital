@extends('layouts.app') <!-- sidebar tetap ada -->

@section('content')
<link rel="stylesheet" href="/css/threads-show.css">

<div class="thread-show">
    <div class="main">
        <div class="thread-content">

            <!-- HEADER THREAD -->
            <header class="app-header">
                @if(auth()->user()->isAdmin())
                    <span class="admin-badge">MODE ADMIN</span>
                @endif

                <h2>{{ $thread->title }}</h2>

                <span class="thread-meta">
                    Posted by:
                    {{ $thread->is_anonymous ? $thread->user->getAnonymousId() : $thread->user->name }}
                    · {{ $thread->created_at->format('d M Y H:i') }}
                    · Status: <strong>{{ ucfirst($thread->status) }}</strong>
                </span>
            </header>

            <!-- THREAD CONTENT -->
            <div class="thread-card">
                <p>{{ $thread->content }}</p>
            </div>

            <!-- ADMIN PANEL -->
            @if(auth()->user()->isAdmin())
                <div class="admin-panel">
                    <h4>🛡 Panel Moderasi</h4>

                    @if($thread->status !== 'locked')
                        <form action="{{ route('report.thread.admin', $thread->id) }}" method="POST">
                            @csrf
                            <textarea name="reason" placeholder="Alasan laporan..." required></textarea>
                            <button type="submit" class="btn-report">🚩 Laporkan & Kunci Diskusi</button>
                        </form>
                    @else
                        <div class="moderation-info">
                            🚫 Diskusi ini telah dikunci.<br>
                            <form action="{{ route('threads.restore', $thread->id) }}" method="POST" style="margin-top: 8px;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-restore">♻️ Restore Diskusi</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endif

            <!-- COMMENTS -->
            <div class="chat-area">
                @forelse($thread->comments as $comment)
                    <div class="chat">
                        <img class="avatar" src="https://i.pravatar.cc/100?img=1">

                        <div class="bubble">
                            <div class="comment-meta">
                                <span class="name">{{ $comment->is_anonymous ? 'Anonymous' : $comment->user->name }}</span>
                                <span class="time">{{ $comment->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <p>{{ $comment->content }}</p>

                            @if(auth()->user()->isAdmin())
                                <div class="comment-actions">
                                    <form action="{{ route('report.comment', $comment->id) }}" method="POST" class="comment-report-form">
                                        @csrf
                                        <button type="submit" title="Laporkan komentar">🚩</button>
                                    </form>
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="comment-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus komentar">🗑️</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- REPLIES -->
                    @foreach($comment->replies as $reply)
                        <div class="chat reply">
                            <img class="avatar" src="https://i.pravatar.cc/100?img=2">

                            <div class="bubble">
                                <div class="comment-meta">
                                    <span class="name">{{ $reply->is_anonymous ? 'Anonymous' : $reply->user->name }}</span>
                                    <span class="time">{{ $reply->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <p>{{ $reply->content }}</p>
                            </div>
                        </div>
                    @endforeach
                @empty
                    <p class="empty-state">Belum ada komentar.</p>
                @endforelse
            </div>

            <!-- COMMENT FORM -->
            @if($thread->status === 'active' || ($thread->status === 'locked' && auth()->user()->isAdmin()))
                <footer class="chat-input">
                    <form action="{{ route('comments.store', $thread->id) }}" method="POST">
                        @csrf
                        <textarea name="message" placeholder="Tulis komentar..." required></textarea>
                        <button type="submit">Kirim</button>
                    </form>
                </footer>
            @elseif($thread->status === 'locked')
                <div class="alert-danger">
                    Diskusi ini dikunci oleh moderator.
                </div>
            @endif

        </div> <!-- /.thread-content -->
    </div> <!-- /.main -->
</div> <!-- /.thread-show -->
@endsection
