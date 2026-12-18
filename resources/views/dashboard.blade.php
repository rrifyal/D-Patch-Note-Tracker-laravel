@extends('layouts.app')

@section('title', 'Dashboard')
@section('topbar', 'Dashboard')

@php
    $categoryLabels = \App\Models\GameChange::LABELS;
    $upcoming = [
        [
            'title' => 'Klasifikasi kategori otomatis',
            'description' => 'Menentukan kategori buff, nerf, fix, atau fitur baru dari teks perubahan secara otomatis.',
        ],
        [
            'title' => 'Prediksi tren update',
            'description' => 'Memperkirakan jadwal patch berikutnya berdasarkan riwayat update tiap game.',
        ],
        [
            'title' => 'Ringkasan patch note otomatis',
            'description' => 'Merangkum isi patch note yang panjang menjadi poin-poin singkat secara otomatis.',
        ],
        [
            'title' => 'Rekomendasi patch terkait',
            'description' => 'Menampilkan patch note lain yang relevan berdasarkan topik dan game yang sama.',
        ],
    ];
@endphp

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Ringkasan game, patch note, dan perubahan terbaru dalam satu tampilan.</p>
        </div>
    </div>

    <section class="stats-grid" aria-label="Statistik">
        <article class="stat-card">
            <p class="stat-label">Total Game</p>
            <p class="stat-value">{{ $stats['games'] }}</p>
            <p class="stat-hint">Game terdaftar</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Total Patch Note</p>
            <p class="stat-value">{{ $stats['patch_notes'] }}</p>
            <p class="stat-hint">Seluruh game</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Total Perubahan</p>
            <p class="stat-value">{{ $stats['changes'] }}</p>
            <p class="stat-hint">Buff, nerf, fix, fitur baru</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Perubahan per Kategori</p>
            <div class="stat-breakdown">
                @foreach ($categoryLabels as $key => $label)
                    <div class="stat-breakdown-item cat-{{ $key }}">
                        <span class="stat-breakdown-label"><span class="dot"></span>{{ $label }}</span>
                        <span class="mono">{{ $stats['categories'][$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <div class="dashboard-grid">
        <section class="card" aria-labelledby="latest-title">
            <div class="card-header">
                <div>
                    <h2 class="section-title" id="latest-title">Patch Note Terbaru</h2>
                    <p class="section-sub">Lima patch note terakhir lintas game.</p>
                </div>
                <a class="link text-sm" href="{{ route('patch-notes.index') }}">Lihat semua</a>
            </div>

            @if ($latestNotes->isEmpty())
                <div class="empty-state">
                    <p class="empty-title">Belum ada patch note</p>
                    <p class="empty-text">Tambahkan patch note pertama melalui Aksi Cepat di samping.</p>
                </div>
            @else
                <div class="list">
                    @foreach ($latestNotes as $note)
                        <article class="list-item">
                            <div class="list-main">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="version-chip">{{ $note->version }}</span>
                                    <h3 class="list-title">{{ $note->title }}</h3>
                                </div>
                                <div class="list-meta">
                                    <span>{{ $note->game?->name ?? 'Game tidak ditemukan' }}</span>
                                    <span class="mono">{{ $note->release_date?->locale('id')->translatedFormat('d M Y') }}</span>
                                </div>
                                @if ($note->summary)
                                    <p class="list-text">{{ \Illuminate\Support\Str::limit($note->summary, 140) }}</p>
                                @endif
                            </div>
                            <div class="list-side">
                                <div class="category-badges">
                                    @foreach ($note->changeCounts() as $category => $count)
                                        @if ($count > 0)
                                            <span class="badge cat-{{ $category }}">{{ $categoryLabels[$category] }} <span class="mono">{{ $count }}</span></span>
                                        @endif
                                    @endforeach
                                </div>
                                <a class="link text-sm" href="{{ route('patch-notes.show', $note) }}">Lihat detail</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="card" aria-labelledby="quick-title">
            <div class="card-header">
                <h2 class="section-title" id="quick-title">Aksi Cepat</h2>
            </div>
            <div class="card-body quick-actions">
                <a href="{{ route('games.create') }}" class="btn btn-primary">Tambah Game</a>

                @if ($stats['games'] > 0)
                    <a href="{{ route('patch-notes.create') }}" class="btn btn-secondary">Tambah Patch Note</a>
                @else
                    <span class="btn btn-secondary is-disabled" aria-disabled="true">Tambah Patch Note</span>
                    <p class="quick-hint">Tambahkan game terlebih dahulu sebelum membuat patch note.</p>
                @endif
            </div>
        </aside>
    </div>

    <section class="card mb-4" aria-labelledby="games-title">
        <div class="card-header">
            <div>
                <h2 class="section-title" id="games-title">Daftar Game</h2>
                <p class="section-sub">Jumlah patch note dan aksi pengelolaan tiap game.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('games.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
                <a href="{{ route('games.create') }}" class="btn btn-secondary btn-sm">Tambah Game</a>
            </div>
        </div>

        @if ($games->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada game</p>
                <p class="empty-text">Tambahkan game pertama untuk mulai mencatat patch note dan perubahannya.</p>
                <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">Tambah Game</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Game</th>
                            <th>Patch Note</th>
                            <th class="hide-sm">Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($games as $game)
                            <tr>
                                <td>
                                    <div class="cell-title">{{ $game->name }}</div>
                                    <div class="cell-sub">{{ collect([$game->genre, $game->developer])->filter()->implode(' · ') ?: 'Tanpa genre & developer' }}</div>
                                </td>
                                <td><span class="cell-num">{{ $game->patch_notes_count }}</span></td>
                                <td class="hide-sm"><span class="mono text-sm muted">{{ $game->created_at?->locale('id')->translatedFormat('d M Y') }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('games.show', $game) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('games.edit', $game) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('games.destroy', $game) }}" data-confirm="Game &quot;{{ $game->name }}&quot; beserta seluruh patch note dan perubahannya akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section aria-labelledby="upcoming-title">
        <div class="mb-3">
            <h2 class="section-title" id="upcoming-title">Fitur akan datang</h2>
            <p class="section-sub">Rencana pengembangan tahap berikutnya.</p>
        </div>
        <div class="upcoming-grid">
            @foreach ($upcoming as $feature)
                <article class="upcoming-card">
                    <div class="upcoming-head">
                        <h3 class="upcoming-title">{{ $feature['title'] }}</h3>
                        <span class="tag-soon">Akan datang</span>
                    </div>
                    <p class="upcoming-desc">{{ $feature['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
