@extends('layouts.app')

@section('title', 'Tambah Game')
@section('topbar', 'Games / Tambah')

@section('content')
    <a href="{{ route('games.index') }}" class="back-link">&larr; Kembali ke Games</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Game</h1>
            <p class="page-subtitle">Daftarkan game baru agar patch note-nya bisa dicatat dan ditelusuri.</p>
        </div>
    </div>

    @include('games._form')
@endsection
