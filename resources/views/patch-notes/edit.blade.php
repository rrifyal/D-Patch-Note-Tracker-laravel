@extends('layouts.app')

@section('title', 'Edit Patch Note')
@section('topbar', 'Patch Notes / Edit')

@section('content')
    <a href="{{ route('patch-notes.show', $patchNote) }}" class="back-link">&larr; Kembali ke Detail Patch Note</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Patch Note</h1>
            <p class="page-subtitle">Perbarui patch note versi <span class="mono">{{ $patchNote->version }}</span> &ldquo;{{ $patchNote->title }}&rdquo;.</p>
        </div>
    </div>

    @include('patch-notes._form')
@endsection
