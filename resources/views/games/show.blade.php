@extends('layouts.app')

@section('title', $game->name)
@section('topbar', 'Games / Detail')

@php($categoryLabels = \App\Models\GameChange::LABELS)

@section('content')
    <a href="{{ route('games.index') }}" class="back-link">&larr; Kembali ke Games</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $game->name }}</h1>
            <p class="page-subtitle">{{ collect([$game->genre, $game->developer])->filter()->implode(' · ') ?: 'Tanpa genre & developer' }}</p>
        </div>
        @auth
            <div class="page-actions">
                <a href="{{ route('patch-notes.create', ['game_id' => $game->id]) }}" class="btn btn-primary">Tambah Patch Note</a>
                <a href="{{ route('games.edit', $game) }}" class="btn btn-secondary">Edit</a>
                <form method="POST" action="{{ route('games.destroy', $game) }}" data-confirm="Game &quot;{{ $game->name }}&quot; beserta seluruh patch note dan perubahannya akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        @endauth
    </div>

    <div class="detail-grid">
        <section class="card" aria-labelledby="about-title">
            <div class="card-header">
                <h2 class="section-title" id="about-title">Tentang Game</h2>
            </div>
            <div class="card-body">
                @if ($game->cover_url)
                    <img src="{{ $game->cover_url }}" alt="Cover {{ $game->name }}" class="detail-cover" loading="lazy" onerror="this.hidden = true">
                @endif

                @if ($game->description)
                    <p class="prose">{{ $game->description }}</p>
                @else
                    <p class="muted text-sm">Belum ada deskripsi untuk game ini.</p>
                @endif
            </div>
        </section>

        <aside class="card" aria-labelledby="summary-title">
            <div class="card-header">
                <h2 class="section-title" id="summary-title">Ringkasan</h2>
            </div>
            <div class="card-body">
                <dl class="meta-list">
                    <div class="meta-row">
                        <dt>Genre</dt>
                        <dd>{{ $game->genre ?: '—' }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Developer</dt>
                        <dd>{{ $game->developer ?: '—' }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Total Patch Note</dt>
                        <dd class="mono">{{ $game->patchNotes->count() }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Total Perubahan</dt>
                        <dd class="mono">{{ $changeTotal }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Perubahan per Kategori</dt>
                        <dd>
                            <div class="category-badges">
                                @foreach ($categoryLabels as $key => $label)
                                    <span class="badge cat-{{ $key }}">{{ $label }} <span class="mono">{{ $categoryCounts[$key] }}</span></span>
                                @endforeach
                            </div>
                        </dd>
                    </div>
                    <div class="meta-row">
                        <dt>Ditambahkan</dt>
                        <dd class="mono text-sm">{{ $game->created_at?->locale('id')->translatedFormat('d M Y') }}</dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>

    <section class="card" aria-labelledby="history-title">
        <div class="card-header">
            <div>
                <h2 class="section-title" id="history-title">Riwayat Patch Note</h2>
                <p class="section-sub">Diurutkan dari tanggal rilis terbaru.</p>
            </div>
            @auth
                <a href="{{ route('patch-notes.create', ['game_id' => $game->id]) }}" class="btn btn-secondary btn-sm">Tambah Patch Note</a>
            @endauth
        </div>

        @if ($game->patchNotes->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada patch note</p>
                @auth
                    <p class="empty-text">Catat update pertama untuk game ini beserta perubahan buff, nerf, fix, atau fitur barunya.</p>
                    <a href="{{ route('patch-notes.create', ['game_id' => $game->id]) }}" class="btn btn-primary btn-sm">Tambah Patch Note</a>
                @else
                    <p class="empty-text">Belum ada patch note yang tercatat untuk game ini.</p>
                @endauth
            </div>
        @else
            <div class="note-list">
                @foreach ($game->patchNotes as $note)
                    <article class="note-item">
                        <div class="note-head">
                            <span class="version-chip">{{ $note->version }}</span>
                            <h3 class="note-title">{{ $note->title }}</h3>
                        </div>
                        <div class="note-meta">
                            <span class="mono">{{ $note->release_date?->locale('id')->translatedFormat('d M Y') }}</span>
                            <span>{{ $note->changes->count() }} perubahan</span>
                        </div>
                        @if ($note->summary)
                            <p class="note-summary">{{ $note->summary }}</p>
                        @endif
                        <div class="note-foot">
                            <div class="category-badges">
                                @foreach ($note->changeCounts() as $category => $count)
                                    @if ($count > 0)
                                        <span class="badge cat-{{ $category }}">{{ $categoryLabels[$category] }} <span class="mono">{{ $count }}</span></span>
                                    @endif
                                @endforeach
                            </div>
                            <div class="note-actions">
                                <a href="{{ route('patch-notes.show', $note) }}" class="btn btn-secondary btn-sm">Lihat</a>
                                @auth
                                    <a href="{{ route('patch-notes.edit', $note) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('patch-notes.destroy', $note) }}" data-confirm="Patch note &quot;{{ $note->version }} — {{ $note->title }}&quot; beserta seluruh perubahannya akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
