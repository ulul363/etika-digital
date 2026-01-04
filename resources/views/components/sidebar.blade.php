<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>SIGED</h3>
        <!-- Toggle button untuk minimize -->
        <button class="sidebar-toggle" id="sidebar-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <ul class="sidebar-menu">
        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
        </li>

        {{-- Admin Menu --}}
        @if(auth()->user()->role == 'admin')
            <li class="menu-title">ADMIN</li>
            <li><a href="{{ route('admin.users.index') }}"
                    class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i>
                    <span>Kelola User</span></a></li>
            <li><a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}"><i
                        class="fas fa-pencil-alt"></i> <span>Kelola Artikel</span></a></li>
            <li><a href="{{ route('admin.forum.index') }}"
                    class="{{ request()->routeIs('admin.forum.*') ? 'active' : '' }}"><i class="fas fa-comments"></i>
                    <span>Kelola Forum</span></a></li>
            <li><a href="{{ route('consultations.index') }}"
                    class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i>
                    <span>Konsultasi Privat</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cogs"></i> <span>Pengaturan
                        Website</span></a></li>
            <li><a href="#"><i class="fas fa-envelope"></i> <span>Pesan Kontak</span></a></li>
        @endif

        {{-- User Menu --}}
        @if(auth()->user()->role == 'user')
            <li class="menu-title">USER</li>
            <!-- Forum Diskusi untuk User -->
            <li><a href="{{ route('threads.index') }}" class="{{ request()->routeIs('threads.*') ? 'active' : '' }}"><i
                        class="fas fa-comments"></i> <span>Forum Diskusi</span></a></li>
            <!-- Riwayat Konsultasi User -->
            <li><a href="{{ route('consultations.index') }}"
                    class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}"><i class="fas fa-history"></i>
                    <span>Riwayat Konsultasi</span></a></li>
            <!-- Chat Konsultasi User -->
            <li><a href="{{ url('chatify') }}"><i class="fas fa-comments"></i> <span>Chat Konsultasi</span></a></li>
            <li><a href="#"><i class="fas fa-user"></i> <span>Profil Saya</span></a></li>
        @endif

        {{-- Konsultan Menu --}}
        @if(auth()->user()->role == 'konsultan')
            <li class="menu-title">KONSULTAN</li>
            <!-- Daftar Konsultasi untuk Konsultan -->
            <li><a href="{{ route('consultations.index') }}"
                    class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i>
                    <span>Daftar Konsultasi</span></a></li>
            <!-- Chat Konsultasi Konsultan -->
            <li><a href="{{ url('chatify') }}"><i class="fas fa-comments"></i> <span>Chat Konsultasi</span></a></li>
            <li><a href="#"><i class="fas fa-user"></i> <span>Profil Saya</span></a></li>
        @endif
    </ul>
</div>

<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>