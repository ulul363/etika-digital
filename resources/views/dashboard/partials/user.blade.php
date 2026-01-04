<div class="dashboard-grid">

    <div class="dashboard-card stat pending">
        <h4>Konsultasi Saya (Pending)</h4>
        <p>{{ $stats['consultations_pending'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat done">
        <h4>Konsultasi Saya (Selesai)</h4>
        <p>{{ $stats['consultations_done'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat threads">
        <h4>Thread Saya</h4>
        <p>{{ $stats['threads'] ?? 0 }}</p>
    </div>

</div>

<div class="dashboard-card recent">
    <h4>Aktivitas Terbaru Saya</h4>
    <ul>
        @forelse($recentActivities as $activity)
            <li>
                {{ $activity->question ?? '-' }}
                <small>
                    ({{ $activity->created_at->diffForHumans() }})
                </small>
            </li>
        @empty
            <li>Belum ada aktivitas.</li>
        @endforelse
    </ul>
</div>