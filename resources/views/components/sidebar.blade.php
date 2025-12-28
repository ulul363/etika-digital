<div class="sidebar">

    <div class="sidebar-header">
        <h3>SIGED</h3>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
        </li>

        @if(auth()->user()->role == 'admin')
            <li class="menu-title">ADMIN</li>
            <li><a href="#">👥 Kelola User</a></li>
            <li>
                <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">
                    📝 Kelola Artikel
                </a>
            </li>
            @if(auth()->user()->isAdmin())
                <li>
                    <a href="{{ route('admin.forum.index') }}"
                        class="{{ request()->routeIs('admin.forum.*') ? 'active' : '' }}">
                        💬 Kelola Forum
                    </a>
                </li>
            @endif
            <li><a href="#">📨 Konsultasi Privat</a></li>
            <li><a href="#">⚙️ Pengaturan Website</a></li>
            <li><a href="#">📩 Pesan Kontak</a></li>
        @endif

        @if(auth()->user()->role == 'user')
            <li class="menu-title">USER</li>
            <li>
                <a href="{{ route('threads.index') }}" class="{{ request()->routeIs('threads.*') ? 'active' : '' }}">
                    💬 Forum Diskusi
                </a>
            </li>
            <li>
                <a href="{{ route('consultations.index') }}"
                    class="{{ request()->routeIs('consultations.*') ? 'active' : '' }}">
                    📨 Riwayat Konsultasi
                </a>
            </li>
            <li>
                <a href="{{ url('chatify') }}">
                    💬 Chat Konsultasi
                </a>
            </li>
            <li><a href="#">🙍 Profil Saya</a></li>
        @endif

        @if(auth()->user()->role == 'konsultan')
            <li class="menu-title">KONSULTAN</li>
            <li><a href="#">📈 Dashboard Konsultan</a></li>
            <li>
                <a href="{{ route('consultations.index') }}">
                    📨 Daftar Konsultasi
                </a>
            </li>
            <li>
                <a href="{{ url('chatify') }}">
                    💬 Chat Konsultasi
                </a>
            </li>
            <li><a href="#">🙍 Profil Saya</a></li>
        @endif

    </ul>
</div>