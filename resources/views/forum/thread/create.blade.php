@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="/css/threads-create.css">

    <div class="thread-create">
        <div class="form-container">
            <h3>Buat Diskusi Baru</h3>

            <form action="{{ route('threads.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="title">Judul</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="content">Isi Diskusi</label>
                    <textarea id="content" name="content" rows="5" required></textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_anonymous" id="anon">
                    <label for="anon">Posting sebagai anonim</label>
                </div>

                <button type="submit" class="btn-submit">Kirim Diskusi</button>
            </form>
        </div>
    </div>
@endsection