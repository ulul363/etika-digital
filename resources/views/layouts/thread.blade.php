<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $thread->title ?? 'Forum' }} - Siged</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/threads-show.css') }}">
</head>

<body>
    <div class="wrapper">

        {{-- SIDEBAR --}}
        @include('components.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="main-content no-padding">

            {{-- TANPA TOPBAR --}}
            @yield('content')

        </div>
    </div>
</body>

</html>