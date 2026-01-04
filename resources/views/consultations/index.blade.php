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
                            <!-- Lihat Detail Konsultasi -->
                            <a href="{{ route('consultations.show', $consultation->id) }}" class="btn btn-sm btn-info">👁
                                Lihat</a>

                            <!-- Link ke Chat Konsultasi -->
                            <a href="{{ url('chatify') }}?consultation_id={{ $consultation->id }}"
                                class="btn btn-sm btn-primary">💬 Chat</a>

                            <!-- Aksi untuk Konsultan: Ambil Konsultasi jika status pending -->
                            @if($consultation->status === 'pending' && $consultation->konsultan_id === null)
                                <form action="{{ route('consultation.take', $consultation->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Ambil Konsultasi</button>
                                </form>
                            @elseif($consultation->status === 'pending' && $consultation->konsultan_id === auth()->id())
                                <!-- Form untuk konsultan memberi jawaban jika status pending dan sudah diambil -->
                                <form action="{{ route('consultation.answer', $consultation->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <input type="text" name="answer" placeholder="Jawaban..." required>
                                    <button type="submit" class="btn btn-sm btn-success">Kirim Jawaban</button>
                                </form>
                            @endif

                            <!-- Menampilkan status 'Selesai' jika konsultasi sudah selesai -->
                            @if($consultation->status === 'done')
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        {{ $data->links() }}
    </div>
@endsection