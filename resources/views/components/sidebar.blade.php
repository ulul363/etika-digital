<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>SIGED</h3>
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
            <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i> <span>Kelola User</span></a></li>
            <li><a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}"><i class="fas fa-pencil-alt"></i> <span>Kelola Artikel</span></a></li>
            <li><a href="{{ route('admin.forum.index') }}" class="{{ request()->routeIs('admin.forum.*') ? 'active' : '' }}"><i class="fas fa-comments"></i> <span>Kelola Forum</span></a></li>
            <li><a href="{{ route('consultations.index') }}" class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i> <span>Konsultasi Privat</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cogs"></i> <span>Pengaturan Website</span></a></li>
        @endif

        {{-- User Menu --}}
        @if(auth()->user()->role == 'user')
            <li class="menu-title">USER</li>
            <li><a href="{{ route('threads.index') }}" class="{{ request()->routeIs('threads.*') ? 'active' : '' }}"><i class="fas fa-comments"></i> <span>Forum Diskusi</span></a></li>
            <li><a href="{{ route('consultations.index') }}" class="{{ request()->routeIs('consultations.index') ? 'active' : '' }}"><i class="fas fa-history"></i> <span>Riwayat Konsultasi</span></a></li>
            <li><a href="{{ route('consultations.create') }}" class="{{ request()->routeIs('consultations.create') ? 'active' : '' }}"><i class="fas fa-plus"></i> <span>Buat Konsultasi Baru</span></a></li>
            <li><a href="{{ url('chatify') }}"><i class="fas fa-comments"></i> <span>Chat Konsultasi</span></a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle {{ request()->routeIs('profile.*') ? 'active' : '' }}" data-toggle="dropdown">
                    <i class="fas fa-user"></i> <span>Profil Saya</span> <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('profile.index') }}"><i class="fas fa-id-card"></i> <span>Profil Saya</span></a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-cogs"></i> <span>Pengaturan Profil</span></a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="sidebar-menu-item logout-item">
                                <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        @endif

        {{-- Konsultan Menu --}}
        @if(auth()->user()->role == 'konsultan')
            @php
                $pendingCount = \App\Models\Consultation::where('konsultan_id', null)->count();
            @endphp
            <li class="menu-title">KONSULTAN</li>
            <li><a href="{{ route('consultations.index') }}" class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i> <span>Daftar Konsultasi</span>
                @if($pendingCount > 0)
                    <span class="badge">{{ $pendingCount }}</span>
                @endif
            </a></li>
            <li><a href="{{ url('chatify') }}"><i class="fas fa-comments"></i> <span>Chat Konsultasi</span></a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle {{ request()->routeIs('profile.*') ? 'active' : '' }}" data-toggle="dropdown">
                    <i class="fas fa-user"></i> <span>Profil Saya</span> <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('profile.index') }}"><i class="fas fa-id-card"></i> <span>Profil Saya</span></a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-cogs"></i> <span>Pengaturan Profil</span></a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="sidebar-menu-item logout-item">
                                <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        @endif
    </ul>
</div>
