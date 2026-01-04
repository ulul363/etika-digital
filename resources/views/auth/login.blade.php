<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

    <div class="auth-container">
        <div class="auth-box">

            <h2 class="title">Selamat Datang</h2>
            <p class="subtitle">Silakan login untuk melanjutkan</p>

            <!-- Pesan Sukses -->
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="form-control">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required class="form-control">
                </div>

                <button type="submit" class="btn">Login</button>

                <p class="switch-auth">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                </p>
            </form>

        </div>
    </div>

</body>

</html>