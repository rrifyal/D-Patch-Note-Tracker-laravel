@extends('layouts.app')

@section('title', 'Patch Notes')
@section('topbar', 'Patch Notes')

@php
    $categoryLabels = \App\Models\GameChange::LABELS;
    $hasFilter = $filters['search'] !== '' || $filters['game_id'] !== '' || $filters['category'] !== '';
    $pillBase = request()->except('category', 'page');
@endphp

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Patch Notes</h1>
            @auth
                <p class="page-subtitle">Catat perubahan buff, nerf, fix, dan fitur baru untuk tiap game.</p>
            @else
                <p class="page-subtitle">Patch note terbaru dari tiap game.</p>
            @endauth
        </div>
        @auth
            <div class="page-actions">
                <a href="{{ route('patch-notes.create') }}" class="btn btn-primary">Tambah Patch Note</a>
            </div>
        @endauth
    </div>

    <form method="GET" action="{{ route('patch-notes.index') }}" class="card filter-card" role="search">
        <div class="filter-row">
            <div class="field field-search">
                <label for="search">Cari patch note</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] }}"
                    class="input"
                    placeholder="Cari versi, judul, ringkasan, atau isi..."
                >
            </div>

            <div class="field">
                <label for="game_id">Game</label>
                <select id="game_id" name="game_id" class="input">
                    <option value="">Semua Game</option>
                    @foreach ($games as $game)
                        <option value="{{ $game->id }}" @selected($filters['game_id'] === (string) $game->id)>{{ $game->name }}</option>
                    @endforeach
                </select>
            </div>

            @if ($filters['category'] !== '')
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
            @endif

            <button type="submit" class="btn btn-secondary">Terapkan</button>

            @if ($hasFilter)
                <a href="{{ route('patch-notes.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </div>

        <div class="filter-pills" role="group" aria-label="Filter kategori">
            <span class="filter-label">Kategori</span>

            <a href="{{ route('patch-notes.index', $pillBase) }}" class="pill {{ $filters['category'] === '' ? 'is-active' : '' }}">
                Semua
            </a>

            @foreach ($categoryLabels as $key => $label)
                <a
                    href="{{ route('patch-notes.index', array_merge($pillBase, ['category' => $key])) }}"
                    class="pill cat-{{ $key }} {{ $filters['category'] === $key ? 'is-active' : '' }}"
                >
                    <span class="pill-dot"></span>{{ $label }}
                </a>
            @endforeach
        </div>
    </form>

    <section class="card" aria-label="Daftar patch note">
        @if ($patchNotes->isEmpty())
            <div class="empty-state">
                @if ($hasFilter)
                    <p class="empty-title">Tidak ada patch note yang cocok</p>
                    <p class="empty-text">Tidak ada patch note yang sesuai dengan pencarian atau filter yang dipilih. Coba ubah filter atau reset.</p>
                    <a href="{{ route('patch-notes.index') }}" class="btn btn-secondary btn-sm">Reset filter</a>
                @else
                    <p class="empty-title">Belum ada patch note</p>
                    @auth
                        <p class="empty-text">Mulai catat update game pertama beserta perubahan buff, nerf, fix, atau fitur barunya.</p>
                        <a href="{{ route('patch-notes.create') }}" class="btn btn-primary btn-sm">Tambah Patch Note</a>
                    @else
                        <p class="empty-text">Belum ada patch note yang tercatat. Patch note akan tampil di sini setelah editor menambahkannya.</p>
                    @endauth
                @endif
            </div>
        @else
            <div class="note-list">
                @foreach ($patchNotes as $note)
                    <article class="note-item">
                        <div class="note-head">
                            <span class="version-chip">{{ $note->version }}</span>
                            <h2 class="note-title">{{ $note->title }}</h2>
                        </div>

                        <div class="note-meta">
                            @if ($note->game)
                                <a href="{{ route('games.show', $note->game) }}" class="link">{{ $note->game->name }}</a>
                            @else
                                <span>Game tidak ditemukan</span>
                            @endif
                            <span class="mono">{{ $note->release_date?->locale('id')->translatedFormat('d M Y') }}</span>
                            <span>{{ $note->changes_count }} perubahan</span>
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

            <div class="table-footer">
                <div class="pagination-bar">
                    <span class="result-count">Menampilkan {{ $patchNotes->firstItem() }}–{{ $patchNotes->lastItem() }} dari {{ $patchNotes->total() }} patch note</span>
                    @include('partials.pagination', ['paginator' => $patchNotes])
                </div>
            </div>
        @endif
    </section>
@endsection
