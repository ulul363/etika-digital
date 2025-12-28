@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="/css/forum-user.css">

    <div class="forum-container">
        <div class="forum-header">
            <h2>Kelola Forum</h2>
        </div>

        <div class="forum-header">
            <h2>Forum Diskusi</h2>

            <a href="{{ route('threads.create') }}" class="btn-add-thread">
                ➕ Buat Diskusi
            </a>
        </div>

        <table class="forum-table">
            <thead>
                <tr>
                    <th>Judul Diskusi</th>
                    <th>Anonim ID</th>
                    <th>Komentar</th>
                    <th>Status Diskusi</th>
                    <th>Tanggal Posting</th>
                    {{-- <th>File</th> --}}
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($threads as $thread)
                    <tr>
                        <td>{{ $thread->title }}</td>

                        <td>
                            @if($thread->is_anonymous)
                                        {{ $thread->is_anonymous
                                ? $thread->user->getAnonymousId()
                                : $thread->user->name
                                                                                                                                                            }}
                            @else
                                {{ $thread->user->name }}
                            @endif
                        </td>

                        <td>
                            @if($thread->reports_count > 0)
                                <span class="text-muted">💬 {{ $thread->comments_count }} Komentar</span>
                            @else
                                <a href="{{ route('threads.show', $thread->id) }}" class="comment-link">
                                    💬 {{ $thread->comments_count }} Komentar
                                </a>
                            @endif
                        </td>

                        <td>
                            @if($thread->reports_count > 0)
                                <span class="status-badge status-locked">Dilaporkan</span>
                            @else
                                <span class="status-badge status-{{ $thread->status }}">{{ ucfirst($thread->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $thread->created_at->format('d M Y H:i') }}</td>
                        {{-- <td>
                            @if($thread->attachment)
                            <a href="{{ asset('storage/' . $thread->attachment) }}" target="_blank">{{
                                basename($thread->attachment) }}</a>
                            @else
                            -
                            @endif
                        </td> --}}
                        <td>
                            @if($thread->status === 'deleted')
                                <span class="status-badge status-deleted">Dihapus</span>
                            @elseif($thread->status === 'locked')
                                <span class="status-badge status-locked">Dikunci</span>
                            @else
                                <span class="status-badge status-active">Aktif</span>
                            @endif
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $threads->links() }}
        </div>
    </div>

@endsection