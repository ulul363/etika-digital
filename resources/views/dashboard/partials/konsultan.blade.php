<div class="dashboard-grid">

    <div class="dashboard-card stat pending">
        <h4>Konsultasi Masuk</h4>
        <p>{{ $stats['consultations_pending'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat done">
        <h4>Konsultasi Selesai</h4>
        <p>{{ $stats['consultations_done'] ?? 0 }}</p>
    </div>

</div>

<div class="dashboard-card recent">
    <h4>Konsultasi Terbaru</h4>
    <ul>
        @forelse($recentActivities as $consultation)
            <li>
                {{ $consultation->question }}
                <small>({{ $consultation->created_at->diffForHumans() }})</small>

                @if($consultation->konsultan_id === null)
                    <form action="{{ route('consultation.take', $consultation->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">Ambil Konsultasi</button>
                    </form>
                @elseif($consultation->status === 'pending' && $consultation->konsultan_id === auth()->id())
                    <!-- Form untuk jawab -->
                    <form action="{{ route('consultation.answer', $consultation->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="text" name="answer" placeholder="Jawaban..." required>
                        <button type="submit" class="btn btn-sm btn-success">Kirim Jawaban</button>
                    </form>
                @endif

                @if($consultation->status === 'done')
                    <span class="badge bg-success">Selesai</span>
                @endif
            </li>
        @empty
            <li>Belum ada konsultasi.</li>
        @endforelse
    </ul>
</div>