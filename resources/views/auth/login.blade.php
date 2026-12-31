<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Janjiara</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/janjiara-mark.svg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <!-- Master Stylesheet (Modular SCSS Source: resources/scss/style.scss) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/janjiara-logo.css') }}">
</head>
<body class="login-page">

    <div class="login-card">
        <div class="login-header">
            <div class="brand">
                @include('janjiara-logo')
            </div>
            <h2>Login Admin</h2>
            <p>Silakan login untuk mengelola undangan pernikahan</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 1.25rem; font-size: 0.85rem; padding: 0.75rem 1rem;">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 1.25rem; font-size: 0.85rem; padding: 0.75rem 1rem;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan password Anda">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; font-size: 0.85rem;">
                <label style="display: flex; align-items: center; gap: 0.4rem; color: #475569; cursor: pointer;">
                    <input type="checkbox" name="remember" value="1" checked style="accent-color: #4f46e5;">
                    <span>Ingat Saya</span>
                </label>

                <a href="{{ url('/') }}" target="_blank" style="color: #4f46e5; text-decoration: none; font-weight: 500;">
                    Lihat Undangan &rarr;
                </a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 0.95rem;">
                Masuk ke Panel Admin
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ url('/') }}" style="color: #64748b; font-size: 0.8rem; text-decoration: none;">
                &larr; Kembali ke Halaman Depan
            </a>
        </div>
    </div>

</body>
</html>
