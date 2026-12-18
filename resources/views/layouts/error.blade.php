<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan') — Patch Note Tracker · Game Update Log</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('pnt-theme');
                var dark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
            } catch (error) {}
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="error-page" id="main-content">
        <div class="error-card">
            <p class="auth-brand-name">Patch Note Tracker</p>
            <p class="auth-brand-sub">Game Update Log</p>

            <div class="mt-4">
                <p class="error-code">@yield('code')</p>
                <h1 class="error-title">@yield('title')</h1>
                <p class="error-text">@yield('message')</p>
                <div class="error-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                        <a href="{{ route('patch-notes.index') }}" class="btn btn-secondary">Lihat Patch Notes</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Ke Halaman Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </main>
</body>
</html>
