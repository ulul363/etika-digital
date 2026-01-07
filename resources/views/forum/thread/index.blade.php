@extends('layouts.app')

{{-- @section('title', 'Forum Diskusi') --}}

@section('content')

<link rel="stylesheet" href="/css/forum-user.css">

<div class="forum-container">
    <div class="forum-header">
        <h2>Forum Diskusi</h2>
        <a href="{{ route('threads.create') }}" class="btn-add-thread">➕ Buat Diskusi</a>
    </div>

    <table id="threads-table" class="forum-table display">
        <thead>
            <tr>
                <th>Judul Diskusi</th>
                <th>Anonim ID</th>
                <th>Komentar</th>
                <th>Status Diskusi</th>
                <th>Tanggal Posting</th>
                @if(auth()->user()->isAdmin())
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($threads as $thread)
                <tr>
                    <td>{{ $thread->title }}</td>
                    <td>{{ $thread->is_anonymous ? $thread->user->getAnonymousId() : $thread->user->name }}</td>
                    <td>
                        <a href="{{ route('threads.show', $thread->id) }}">
                            💬 {{ $thread->comments_count }} Komentar
                        </a>
                    </td>
                    <td>
                        @if($thread->reports_count > 0)
                            <span class="status-badge status-locked">Dilaporkan</span>
                        @else
                            <span class="status-badge status-{{ $thread->status }}">{{ ucfirst($thread->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $thread->created_at->format('d M Y H:i') }}</td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        @if($thread->status !== 'locked')
                            <form action="{{ route('report.thread.admin', $thread->id) }}" method="POST">
                                @csrf
                                <button class="action-btn action-edit" type="submit">🚩</button>
                            </form>
                        @else
                            <form action="{{ route('threads.restore', $thread->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="action-btn action-delete" type="submit">♻️</button>
                            </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
