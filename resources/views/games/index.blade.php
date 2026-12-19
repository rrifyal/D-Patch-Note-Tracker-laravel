@extends('layouts.app')

@section('title', 'Games')
@section('topbar', 'Games')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Games</h1>
            @auth
                <p class="page-subtitle">Kelola daftar game dan lihat riwayat patch note-nya.</p>
            @else
                <p class="page-subtitle">Daftar game yang tersedia beserta riwayat patch note-nya.</p>
            @endauth
        </div>
        @auth
            <div class="page-actions">
                <a href="{{ route('games.create') }}" class="btn btn-primary">Tambah Game</a>
            </div>
        @endauth
    </div>

    <form method="GET" action="{{ route('games.index') }}" class="card filter-card" role="search">
        <div class="filter-row">
            <div class="field field-search">
                <label for="search">Cari game</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    class="input"
                    placeholder="Cari nama, genre, atau developer..."
                >
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('games.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </div>
    </form>

    <section class="card" aria-label="Daftar game">
        @if ($games->isEmpty())
            <div class="empty-state">
                @if ($search !== '')
                    <p class="empty-title">Game tidak ditemukan</p>
                    <p class="empty-text">Tidak ada game yang cocok dengan pencarian &ldquo;{{ $search }}&rdquo;. Coba kata kunci lain atau reset pencarian.</p>
                    <a href="{{ route('games.index') }}" class="btn btn-secondary btn-sm">Reset pencarian</a>
                @else
                    <p class="empty-title">Belum ada game</p>
                    @auth
                        <p class="empty-text">Tambahkan game pertama untuk mulai mencatat patch note dan perubahannya.</p>
                        <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">Tambah Game</a>
                    @else
                        <p class="empty-text">Belum ada game yang tercatat. Daftar game akan tampil di sini setelah editor menambahkannya.</p>
                    @endauth
                @endif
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
                                        @auth
                                            <a href="{{ route('games.edit', $game) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('games.destroy', $game) }}" data-confirm="Game &quot;{{ $game->name }}&quot; beserta seluruh patch note dan perubahannya akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endauth
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="pagination-bar">
                    <span class="result-count">Menampilkan {{ $games->firstItem() }}–{{ $games->lastItem() }} dari {{ $games->total() }} game</span>
                    @include('partials.pagination', ['paginator' => $games])
                </div>
            </div>
        @endif
    </section>
@endsection
