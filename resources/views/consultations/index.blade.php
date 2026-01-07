@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/consultation.css') }}">

<div class="consultations-container">
    <h2>Riwayat Konsultasi</h2>

    <div class="table-wrapper">
        <table class="table-consultations">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Status</th>
                    <th>Konsultan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $consultation)
                <tr>
                    <td>{{ $consultation->question }}</td>
                    <td>
                        <span class="status-badge 
                            {{ $consultation->status === 'pending' ? 'status-pending' : 'status-approved' }}">
                            {{ ucfirst($consultation->status) }}
                        </span>
                    </td>
                    <td>{{ $consultation->expert?->name ?? '-' }}</td>
                    <td>
                        {{-- USER --}}
                        @if(auth()->user()->role === 'user')
                            <a href="{{ url('/chatify') }}" class="btn btn-primary">Buka Chat</a>
                        @endif

                        {{-- KONSULTAN --}}
                        @if(auth()->user()->role === 'konsultan')
                            @if($consultation->konsultan_id === null)
                                <form action="{{ route('consultation.take', $consultation->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-warning">Ambil</button>
                                </form>
                            @elseif($consultation->konsultan_id === auth()->id() && $consultation->status === 'pending')
                                <form action="{{ route('consultation.answer', $consultation->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="text" name="answer" placeholder="Jawaban akhir" required>
                                    <button class="btn btn-success">Selesaikan</button>
                                </form>
                            @endif
                        @endif

                        {{-- ADMIN --}}
                        @if(auth()->user()->role === 'admin')
                            <span class="text-muted">Monitoring</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Belum ada konsultasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="pagination">
        {{ $data->links() }}
    </div>
</div>
@endsection
