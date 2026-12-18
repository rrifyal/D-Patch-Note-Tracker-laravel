@extends('layouts.app')

@section('title', 'Analytics')
@section('topbar', 'Analytics')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Analytics</h1>
            <p class="page-subtitle">Analisis tren patch note dan perubahan berdasarkan data yang tercatat.</p>
        </div>
    </div>

    <section class="stats-grid" aria-label="Ringkasan angka">
        <article class="stat-card">
            <p class="stat-label">Total Game</p>
            <p class="stat-value">{{ $analytics['totals']['games'] }}</p>
            <p class="stat-hint">Game terdaftar</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Total Patch Note</p>
            <p class="stat-value">{{ $analytics['totals']['patch_notes'] }}</p>
            <p class="stat-hint">Seluruh game</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Total Perubahan</p>
            <p class="stat-value">{{ $analytics['totals']['changes'] }}</p>
            <p class="stat-hint">Seluruh kategori</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Rata-rata per Patch Note</p>
            <p class="stat-value">{{ number_format($analytics['totals']['average'], 1, ',', '.') }}</p>
            <p class="stat-hint">Perubahan per patch note</p>
        </article>
    </section>

    <div class="charts-grid">
        <section class="card chart-card" aria-labelledby="chart-category-title">
            <div class="card-header">
                <h2 class="section-title" id="chart-category-title">Perubahan per Kategori</h2>
                <p class="section-sub">Komposisi seluruh perubahan berdasarkan kategori buff, nerf, fix, dan fitur baru.</p>
            </div>
            <div class="chart-body">
                @if ($analytics['totals']['changes'] > 0)
                    <div class="chart-wrap">
                        <canvas id="chart-category" role="img" aria-label="Grafik donat komposisi perubahan per kategori"></canvas>
                    </div>
                @else
                    <div class="chart-empty">Belum ada perubahan untuk ditampilkan.</div>
                @endif
            </div>
        </section>

        <section class="card chart-card" aria-labelledby="chart-notes-title">
            <div class="card-header">
                <h2 class="section-title" id="chart-notes-title">Jumlah Patch Note per Game</h2>
                <p class="section-sub">Banyaknya patch note yang tercatat untuk setiap game.</p>
            </div>
            <div class="chart-body">
                @if ($analytics['totals']['patch_notes'] > 0)
                    <div class="chart-wrap">
                        <canvas id="chart-notes" role="img" aria-label="Grafik batang jumlah patch note per game"></canvas>
                    </div>
                @else
                    <div class="chart-empty">Belum ada patch note untuk ditampilkan.</div>
                @endif
            </div>
        </section>

        <section class="card chart-card" aria-labelledby="chart-category-game-title">
            <div class="card-header">
                <h2 class="section-title" id="chart-category-game-title">Komposisi Perubahan per Game</h2>
                <p class="section-sub">Banyaknya perubahan tiap kategori pada setiap game, ditumpuk dalam satu batang.</p>
            </div>
            <div class="chart-body">
                @if ($analytics['totals']['changes'] > 0)
                    <div class="chart-wrap">
                        <canvas id="chart-category-game" role="img" aria-label="Grafik batang bertumpuk komposisi perubahan per game"></canvas>
                    </div>
                @else
                    <div class="chart-empty">Belum ada perubahan untuk ditampilkan.</div>
                @endif
            </div>
        </section>

        <section class="card chart-card" aria-labelledby="chart-activity-title">
            <div class="card-header">
                <h2 class="section-title" id="chart-activity-title">Aktivitas Patch Note per Bulan</h2>
                <p class="section-sub">Jumlah patch note yang dirilis setiap bulan berdasarkan tanggal rilis.</p>
            </div>
            <div class="chart-body">
                @if ($analytics['totals']['patch_notes'] > 0)
                    <div class="chart-wrap">
                        <canvas id="chart-activity" role="img" aria-label="Grafik garis aktivitas patch note per bulan"></canvas>
                    </div>
                @else
                    <div class="chart-empty">Belum ada patch note untuk ditampilkan.</div>
                @endif
            </div>
        </section>
    </div>

    <p class="chart-note">
        Semua grafik di atas adalah agregasi langsung dari data yang Anda masukkan.
        Warna grafik mengikuti mode terang/gelap yang sedang aktif.
    </p>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        window.PNT_ANALYTICS = @json($analytics);
    </script>
    <script src="{{ asset('js/analytics.js') }}"></script>
@endpush
