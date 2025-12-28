@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="/css/consultation.css">

    <div class="forum-container">
        <h2>Riwayat Konsultasi</h2>

        <table class="forum-table">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $consultation)
                    <tr>
                        <td>{{ Str::limit($consultation->question ?? $consultation->topic, 50) }}</td>
                        <td>
                            <span class="status-badge status-{{ $consultation->status }}">
                                {{ ucfirst($consultation->status) }}
                            </span>
                        </td>
                        <td>{{ $consultation->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('consultations.show', $consultation->id) }}">👁</a>
                            <a href="{{ url('chatify') }}?consultation_id={{ $consultation->id }}" class="btn-chat">
                                💬 Chat
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $data->links() }}
    </div>
@endsection