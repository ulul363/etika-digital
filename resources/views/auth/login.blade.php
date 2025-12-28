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

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>

                <button class="btn">Login</button>

                <p class="switch-auth">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                </p>
            </form>

        </div>
    </div>

</body>

</html>