@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="/css/forum-admin.css">

    <div class="forum-container">
        <h2>Kelola Forum</h2>

        <table class="forum-table">
            <thead>
                <tr>
                    <th>Judul Diskusi</th>
                    <th>Anonim ID</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($threads as $thread)
                    <tr>
                        <td>{{ $thread->title }}</td>
                        <td>
                            {{ $thread->is_anonymous 
                            ? $thread->user?->getAnonymousId() 
                            : $thread->user?->name }}
                        </td>

                        <td>
                            @if($thread->status === 'deleted')
                                <span class="status-badge status-deleted">Dihapus</span>
                            @elseif($thread->status === 'locked')
                                <span class="status-badge status-locked">Dikunci</span>
                            @else
                                <span class="status-badge status-active">Aktif</span>
                            @endif
                        </td>

                        <td>{{ $thread->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="table-actions">
                                <!-- View Thread -->
                                <a href="{{ route('threads.show', $thread->id) }}" class="action-btn action-view">👁</a>

                                <!-- Delete Thread -->
                                <form action="{{ route('admin.thread.delete', $thread->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus diskusi?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $threads->links() }}
    </div>
@endsection
