@extends('layouts.thread')

@section('content')
    <div class="forum-container">
        <div class="alert alert-warning reported-box">
            <h3>🚩 Diskusi Ditinjau Moderator</h3>
            <p>
                Diskusi ini sedang ditinjau karena diduga melanggar aturan forum.
                Untuk sementara, diskusi dikunci.
            </p>

            <a href="{{ route('threads.index') }}" class="btn-back">
                ← Kembali ke Forum
            </a>
        </div>
    </div>
@endsection