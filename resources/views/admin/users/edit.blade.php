@extends('layouts.app')

@section('title', 'Detail User')

<link rel="stylesheet" href="{{ asset('css/user-show.css') }}">

@section('content')
    <div class="admin-user-detail">
        <div class="user-header">
            <h2>Detail User: {{ $user->name }}</h2>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> <span class="role-badge">{{ ucfirst($user->role) }}</span></p>
            <p><strong>Status:</strong> <span
                    class="{{ $user->is_active ? 'active-status' : 'inactive-status' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </p>
        </div>

        <div class="user-details">
            <div class="user-info">
                <p><strong>Terdaftar pada:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
                <p><strong>Terakhir login:</strong> {{ $user->last_login_at ?? 'Belum ada data' }}</p>
            </div>

            <div class="user-activities">
                <h3>Aktivitas Terbaru:</h3>
                <ul>
                    @foreach($user->forumThreads as $thread)
                        <li>Forum Thread: "{{ $thread->title }}"</li>
                    @endforeach
                </ul>

                <h3>Konsultasi Terbaru:</h3>
                <ul>
                    @foreach($user->consultations as $consultation)
                        <li>Konsultasi: "{{ $consultation->question }}"</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="user-actions">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn-primary">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} User</button>
            </form>

            <form action="{{ route('users.role', $user->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="role-select">
                    <select name="role">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="moderator" {{ $user->role === 'moderator' ? 'selected' : '' }}>Moderator</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <button type="submit" class="btn-secondary">Update Role</button>
                </div>
            </form>
        </div>
    </div>
@endsection