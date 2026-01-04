@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/threads-create.css') }}">

    <div class="thread-create">
        <div class="form-container">
            <h3>Buat Diskusi Baru</h3>

            <form action="{{ route('threads.store') }}" method="POST">
                @csrf

                <!-- Judul Diskusi -->
                <div class="form-group">
                    <label for="title">Judul Diskusi</label>
                    <input type="text" id="title" name="title" placeholder="Masukkan judul diskusi..." required>
                </div>

                <!-- Isi Diskusi -->
                <div class="form-group">
                    <label for="content">Isi Diskusi</label>
                    <textarea id="content" name="content" rows="6" placeholder="Tulis isi diskusi di sini..."
                        required></textarea>
                </div>

                <!-- Posting Anonim -->
                <div class="form-check">
                    <input type="checkbox" name="is_anonymous" id="anon">
                    <label for="anon">Posting sebagai anonim</label>
                </div>

                <!-- Tombol Kirim -->
                <button type="submit" class="btn-submit">Kirim Diskusi</button>
            </form>
        </div>
    </div>
@endsection