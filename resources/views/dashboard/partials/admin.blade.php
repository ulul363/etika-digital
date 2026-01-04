{{-- ADMIN STAT --}}
<div class="dashboard-grid">

    <div class="dashboard-card stat users">
        <h4>Total User</h4>
        <p>{{ $stats['total_users'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat pending">
        <h4>Konsultasi Pending</h4>
        <p>{{ $stats['consultations_pending'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat done">
        <h4>Konsultasi Selesai</h4>
        <p>{{ $stats['consultations_done'] ?? 0 }}</p>
    </div>

    <div class="dashboard-card stat threads">
        <h4>Forum Thread</h4>
        <p>{{ $stats['threads'] ?? 0 }}</p>
    </div>

</div>

{{-- ADMIN RECENT --}}
<div class="dashboard-card recent">
    <h4>Konsultasi Terbaru</h4>
    <ul>
        @forelse($recentActivities as $activity)
            <li>
                {{ $activity->question ?? '-' }}
                <small>
                    ({{ $activity->created_at->diffForHumans() }})
                </small>
            </li>
        @empty
            <li>Belum ada data.</li>
        @endforelse
    </ul>
</div>