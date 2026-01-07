@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="/css/profile-index.css">

    <div class="profile-container">
        <h3>Profil Saya</h3>
        <div class="profile-info">
            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('images/default-avatar.png') }}" alt="Foto Profil" class="profile-avatar">

            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        </div>
    </div>
@endsection
