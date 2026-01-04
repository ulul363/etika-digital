@extends('layouts.app')

@section('title', 'Pengaturan Website')

@section('content')

<!-- Load CSS khusus halaman settings -->
<link rel="stylesheet" href="{{ asset('css/settings.css') }}">

<div class="setting-container">
    <h2>Pengaturan Website</h2>

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- Nama Website --}}
        <div class="form-group">
            <label for="site_name">Nama Website</label>
            <input type="text" name="site_name" id="site_name"
                   value="{{ old('site_name', $settings?->site_name) }}"
                   class="form-control" required>
        </div>

        {{-- Deskripsi Website --}}
        <div class="form-group">
            <label for="site_description">Deskripsi Website</label>
            <textarea name="site_description" id="site_description" class="form-control" required>{{ old('site_description', $settings?->site_description) }}</textarea>
        </div>

        {{-- Logo --}}
        <div class="form-group">
            <label for="logo">Logo Website</label>
            <input type="file" name="logo" id="logo" class="form-control">
            @if($settings?->logo)
    <img src="{{ asset('storage/' . str_replace('public/', '', $settings->logo)) }}" alt="Logo Website" width="150">
@endif
        </div>

        {{-- Tombol Submit --}}
        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
    </form>
</div>

@endsection
