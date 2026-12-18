@extends('layouts.app')

@section('title', 'Tambah Patch Note')
@section('topbar', 'Patch Notes / Tambah')

@section('content')
    <a href="{{ route('patch-notes.index') }}" class="back-link">&larr; Kembali ke Patch Notes</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Patch Note</h1>
            <p class="page-subtitle">Catat update game beserta seluruh perubahannya.</p>
        </div>
    </div>

    @if ($games->isEmpty())
        <div class="card">
            <div class="empty-state">
                <p class="empty-title">Belum ada game</p>
                <p class="empty-text">Tambahkan game terlebih dahulu sebelum membuat patch note.</p>
                <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">Tambah Game</a>
            </div>
        </div>
    @else
        @include('patch-notes._form')
    @endif
@endsection
