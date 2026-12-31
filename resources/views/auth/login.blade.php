<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Janjiarsa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/janjiarsa-mark.svg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/janjiarsa-logo.css') }}">
</head>
<body class="login-page">

    <main class="login-card">
        <div class="login-header">
            <div class="brand">
                @include('janjiarsa-logo')
            </div>
            <h1>Login Admin</h1>
            <p>Masuk untuk mengelola undangan dan pesanan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success" role="alert">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@contoh.com">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Kata sandi</label>
                <div class="login-secret">
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                    <button type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password" id="toggle-password">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                            <path d="M2 12Q12 -4 22 12Q12 28 2 12Z"/><circle cx="12" cy="12" r="3"/>
                            <path class="eye-strike" d="M3 3L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="login-remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya di perangkat ini
            </label>
            <button type="submit" class="btn login-submit">Masuk ke panel admin</button>
        </form>

        <a class="login-home" href="{{ route('home') }}">&larr; Kembali ke halaman depan</a>
    </main>
    <script>
        const password = document.getElementById('password');
        document.getElementById('toggle-password').addEventListener('click', function () {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            this.setAttribute('aria-pressed', String(show));
        });
    </script>
</body>
</html>
