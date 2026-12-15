<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075985">
    <title>Login Admin | Alfa Train Information</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-shell">
        <a href="{{ route('home') }}" class="login-back"><i class="bi bi-arrow-left me-2"></i>Kembali ke halaman utama</a>
        <main class="login-card">
            <a class="login-brand" href="{{ route('home') }}"><span class="sidebar-logo"><i class="bi bi-train-front-fill"></i></span><span>Alfa <strong>Train</strong><small>INFORMATION</small></span></a>
            <div class="login-heading"><span class="login-kicker">LOGIN ADMIN</span><h1>Masuk ke panel admin</h1><p>Kelola data jadwal kereta dari halaman ini.</p></div>
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('admin.login.store') }}" method="post" class="login-form">
                @csrf
                <div class="mb-3"><label class="form-label" for="username">Username</label><div class="input-icon"><i class="bi bi-person"></i><input class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" type="text" autocomplete="username" required autofocus></div>@error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
                <div class="mb-4"><label class="form-label" for="password">Password</label><div class="input-icon"><i class="bi bi-lock"></i><input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required></div>@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
                <button class="btn btn-login w-100" type="submit">Masuk</button>
            </form>
            <p class="login-footnote"><i class="bi bi-shield-check me-1"></i>Halaman ini hanya untuk administrator.</p>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
