@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="/css/threads-edit.css">

    <div class="thread-edit">
        <div class="form-container">
            <h3>Edit Diskusi</h3>

            <form action="{{ route('threads.update', $thread->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title">Judul Thread</label>
                    <input type="text" id="title" name="title" required value="{{ old('title', $thread->title) }}">
                </div>

                <div class="form-group">
                    <label for="content">Isi Diskusi</label>
                    <textarea id="content" name="content" rows="6"
                        required>{{ old('content', $thread->content) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_anonymous" id="anon" {{ $thread->is_anonymous ? 'checked' : '' }}>
                    <label for="anon">Posting sebagai anonim</label>
                </div>

                <button type="submit" class="btn-submit">Update Diskusi</button>
            </form>
        </div>
    </div>
@endsection