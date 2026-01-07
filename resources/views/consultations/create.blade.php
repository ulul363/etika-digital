@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="{{ asset('css/consultation-create.css') }}">

    <div class="consultation-form">
        <h3>Buat Konsultasi Baru</h3>

        <form action="{{ route('consultations.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="question">Pertanyaan</label>
                <textarea name="question" id="question" rows="5" required></textarea>
            </div>

            <button type="submit">Kirim Konsultasi</button>
        </form>
    </div>

@endsection