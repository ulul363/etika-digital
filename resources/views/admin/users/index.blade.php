@extends('layouts.app')

{{-- @section('title', 'Kelola User') --}}

<link rel="stylesheet" href="/css/user-index.css">

@section('content')
    <div class="user-management-container">
        <h2>Daftar User</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table id="users-table" class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </td>
                        <td>
                            <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} User">
                                    <i class="fas fa-power-off"></i> <!-- Ikon untuk status aktif/nonaktif -->
                                </button>
                            </form>
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i> <!-- Ikon untuk detail -->
                            </a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning" title="Edit User">
                                <i class="fas fa-edit"></i> <!-- Ikon untuk edit -->
                            </a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus user?')" class="btn btn-danger" title="Hapus User">
                                    <i class="fas fa-trash"></i> <!-- Ikon untuk hapus -->
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection