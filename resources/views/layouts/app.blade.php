<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Siged</title>

    {{-- Dashboard CSS --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    {{-- Styles khusus halaman --}}
    @stack('styles')
</head>

<body>

    <div class="wrapper">

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content --}}
        <div class="main-content">

            <header class="topbar">
                <h2>@yield('title')</h2>

                <div class="topbar-right">
                    <span class="username">{{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="logout-btn">Logout</button>
                    </form>
                </div>
            </header>

            <section class="content-area">
                @yield('content')
            </section>

        </div>
    </div>

    @stack('scripts')

    @push('scripts')
        <script src="https://js.pusher.com/beams/2.1.0/push-notifications-cdn.js"></script>
        <script>
            window.Laravel = {
                userId: {{ auth()->id() }}
        };
        </script>
        <script src="{{ asset('js/beams.js') }}"></script>
        <script src="{{ asset('js/consultations.js') }}"></script>
    @endpush

</body>

</html>