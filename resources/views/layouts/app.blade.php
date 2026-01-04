<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Siged</title>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

</head>

<body>
    <div class="wrapper">
        @include('components.sidebar')

        <div class="main-content">
            <header class="topbar">
                <h2>@yield('title')</h2>
                {{-- <div class="topbar-right">
                    <span class="username">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="logout-btn">Logout</button>
                    </form>
                </div> --}}
            </header>

            <section class="content-area">
                @yield('content')
            </section>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const overlay = document.getElementById('sidebar-overlay');

        // Atur margin konten desktop
        function setDesktopMargin() {
            if (sidebar.classList.contains('minimized')) {
                mainContent.style.marginLeft = '80px';
            } else {
                mainContent.style.marginLeft = '250px';
            }
        }

        // Toggle sidebar
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth > 768) {
                // Desktop → minimize
                sidebar.classList.toggle('minimized');
                setDesktopMargin();
            } else {
                // Mobile → slide
                sidebar.classList.toggle('open');
                overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
            }
        });

        // Klik overlay untuk menutup sidebar mobile
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.style.display = 'none';
        });

        // Resize event
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                overlay.style.display = 'none';
                sidebar.classList.remove('open');
                setDesktopMargin();
            } else {
                mainContent.style.marginLeft = '0';
            }
        });

        // Inisialisasi margin desktop
        if (window.innerWidth > 768) {
            setDesktopMargin();
        }
    </script>

    <script>
        $(document).ready(function () {
            // Cek apakah tabel threads-table ada
            if ($('#threads-table').length) {
                $('#threads-table').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    "columnDefs": [
                        { "orderable": false, "targets": [5] } // Kolom Aksi tidak bisa di-sort
                    ],
                    "language": {
                        "search": "Cari:",
                        "lengthMenu": "Tampilkan _MENU_ entri",
                        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                        "paginate": {
                            "first": "Pertama",
                            "last": "Terakhir",
                            "next": "→",
                            "previous": "←"
                        },
                        "zeroRecords": "Data tidak ditemukan",
                        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                        "infoFiltered": "(disaring dari _MAX_ total entri)"
                    }
                });
            }
        });
    </script>

</body>

</html>