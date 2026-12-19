@extends('layouts.app')

@section('title', $patchNote->title)
@section('topbar', 'Patch Notes / Detail')

@php($categoryLabels = \App\Models\GameChange::LABELS)

@section('content')
    <a href="{{ route('patch-notes.index') }}" class="back-link">&larr; Kembali ke Patch Notes</a>

    <div class="page-header">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="version-chip">{{ $patchNote->version }}</span>
                @if ($patchNote->game)
                    <a href="{{ route('games.show', $patchNote->game) }}" class="link text-sm">{{ $patchNote->game->name }}</a>
                @endif
            </div>
            <h1 class="page-title">{{ $patchNote->title }}</h1>
            <p class="page-subtitle">Dirilis <span class="mono">{{ $patchNote->release_date?->locale('id')->translatedFormat('d F Y') }}</span> · {{ $patchNote->changes->count() }} perubahan tercatat</p>
        </div>
        @auth
            <div class="page-actions">
                <a href="{{ route('patch-notes.edit', $patchNote) }}" class="btn btn-secondary">Edit</a>
                <form method="POST" action="{{ route('patch-notes.destroy', $patchNote) }}" data-confirm="Patch note &quot;{{ $patchNote->version }} — {{ $patchNote->title }}&quot; beserta seluruh perubahannya akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        @endauth
    </div>

    <div class="detail-grid">
        <section class="card" aria-labelledby="note-content-title">
            <div class="card-header">
                <h2 class="section-title" id="note-content-title">Isi Patch Note</h2>
            </div>
            <div class="card-body stack">
                @if ($patchNote->summary)
                    <div>
                        <h3 class="section-title">Ringkasan</h3>
                        <p class="prose mt-2">{{ $patchNote->summary }}</p>
                    </div>
                @endif

                @if ($patchNote->content)
                    <div>
                        <h3 class="section-title">{{ $patchNote->summary ? 'Penjelasan Lengkap' : 'Ringkasan & Penjelasan' }}</h3>
                        <p class="prose mt-2">{{ $patchNote->content }}</p>
                    </div>
                @endif

                @if (! $patchNote->summary && ! $patchNote->content)
                    <p class="muted text-sm">Belum ada ringkasan atau isi untuk patch note ini.</p>
                @endif
            </div>
        </section>

        <aside class="card" aria-labelledby="note-summary-title">
            <div class="card-header">
                <h2 class="section-title" id="note-summary-title">Ringkasan Data</h2>
            </div>
            <div class="card-body">
                <dl class="meta-list">
                    <div class="meta-row">
                        <dt>Game</dt>
                        <dd>
                            @if ($patchNote->game)
                                <a href="{{ route('games.show', $patchNote->game) }}" class="link">{{ $patchNote->game->name }}</a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div class="meta-row">
                        <dt>Versi</dt>
                        <dd class="mono">{{ $patchNote->version }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Tanggal Rilis</dt>
                        <dd class="mono">{{ $patchNote->release_date?->format('Y-m-d') }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Total Perubahan</dt>
                        <dd class="mono">{{ $patchNote->changes->count() }}</dd>
                    </div>
                    <div class="meta-row">
                        <dt>Perubahan per Kategori</dt>
                        <dd>
                            <div class="category-badges">
                                @foreach ($categoryLabels as $key => $label)
                                    <span class="badge cat-{{ $key }}">{{ $label }} <span class="mono">{{ $counts[$key] }}</span></span>
                                @endforeach
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>

    <section class="card" aria-labelledby="changes-title">
        <div class="card-header">
            <div>
                <h2 class="section-title" id="changes-title">Perubahan</h2>
                <p class="section-sub">Daftar perubahan pada patch ini, dikelompokkan berdasarkan kategori.</p>
            </div>
            @auth
                <a href="{{ route('patch-notes.edit', $patchNote) }}" class="btn btn-secondary btn-sm">Edit Perubahan</a>
            @endauth
        </div>
        <div class="card-body">
            @if (empty($groupedChanges))
                <div class="empty-state">
                    <p class="empty-title">Belum ada perubahan</p>
                    @auth
                        <p class="empty-text">Tambahkan perubahan buff, nerf, fix, atau fitur baru melalui tombol Edit Perubahan.</p>
                    @else
                        <p class="empty-text">Belum ada perubahan yang tercatat pada patch note ini.</p>
                    @endauth
                </div>
            @else
                @foreach ($groupedChanges as $category => $items)
                    <div class="change-group">
                        <div class="change-group-head">
                            <span class="badge cat-{{ $category }}">{{ $categoryLabels[$category] }}</span>
                            <span class="muted text-sm">{{ $items->count() }} perubahan</span>
                        </div>
                        <div class="change-list">
                            @foreach ($items as $change)
                                <article class="change-item cat-{{ $category }}">
                                    @if ($change->title)
                                        <h3 class="change-title">{{ $change->title }}</h3>
                                    @endif
                                    <p class="change-desc">{{ $change->description }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
@endsection
