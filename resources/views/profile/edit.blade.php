@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="/css/profile-edit.css">

    <div class="profile-edit-container">
        <h3>Pengaturan Profil</h3>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" value="{{ Auth::user()->name }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ Auth::user()->email }}" required>
            </div>

            <div class="form-group">
                <label for="avatar">Foto Profil</label>
                <input type="file" name="avatar" id="avatar">
            </div>

            <!-- Tombol Simpan Perubahan -->
            <button type="submit">Simpan Perubahan</button>

            <!-- Tombol Batal -->
            <button type="reset" class="btn-cancel">Batal</button>
        </form>
    </div>
@endsection
