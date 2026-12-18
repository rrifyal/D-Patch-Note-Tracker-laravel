@extends('layouts.app')

@section('title', 'Edit Game')
@section('topbar', 'Games / Edit')

@section('content')
    <a href="{{ route('games.show', $game) }}" class="back-link">&larr; Kembali ke Detail Game</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Game</h1>
            <p class="page-subtitle">Perbarui informasi game &ldquo;{{ $game->name }}&rdquo;.</p>
        </div>
    </div>

    @include('games._form')
@endsection
