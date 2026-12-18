<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') — Patch Note Tracker · Game Update Log</title>
    <meta name="description" content="Patch Note Tracker — Game Update Log.">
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
<body class="auth-body">
    <main class="auth-split">
        <section class="auth-brand-panel" aria-label="Tentang aplikasi">
            <div>
                <p class="auth-brand-name">Patch Note Tracker</p>
                <p class="auth-brand-sub">Game Update Log</p>
            </div>

            <div class="auth-copy">
                <h1>Catat, telusuri, dan analisis patch note game dalam satu tempat.</h1>
                <p>Kelola daftar game, dokumentasikan setiap perubahan buff, nerf, fix, dan fitur baru, lalu lihat rangkumannya dalam grafik yang mudah dibaca.</p>
                <ul class="auth-points">
                    <li>Riwayat patch note lengkap untuk setiap game.</li>
                    <li>Kategori perubahan dengan warna yang konsisten.</li>
                    <li>Empat grafik analytics dari data yang Anda masukkan.</li>
                </ul>
            </div>

            <p class="auth-foot">Patch Note Tracker — Game Update Log</p>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-top">
                <button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="M4.9 4.9l1.4 1.4"/><path d="M17.7 17.7l1.4 1.4"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="M4.9 19.1l1.4-1.4"/><path d="M17.7 6.3l1.4-1.4"/></svg>
                </button>
            </div>

            <div class="auth-form-wrap">
                @yield('content')
            </div>
        </section>
    </main>

    @include('partials.flash')

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
