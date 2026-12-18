@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="auth-heading">Daftar</h1>
    <p class="auth-lead">Buat akun baru untuk mulai mencatat patch note game.</p>

    @if ($errors->any())
        <div class="alert alert-error mt-4" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama tampilan <span class="req">*</span></label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                autocomplete="name"
                autofocus
                placeholder="Nama Anda"
                class="input @error('name') is-invalid @enderror"
                required
            >
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email <span class="req">*</span></label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                placeholder="nama@email.com"
                class="input @error('email') is-invalid @enderror"
                required
            >
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password <span class="req">*</span></label>
            <div class="password-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="input @error('password') is-invalid @enderror"
                    required
                >
                <button
                    type="button"
                    class="password-toggle"
                    data-password-toggle="#password"
                    aria-label="Tampilkan password"
                >Lihat</button>
            </div>
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi password <span class="req">*</span></label>
            <div class="password-wrap">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="input"
                    required
                >
                <button
                    type="button"
                    class="password-toggle"
                    data-password-toggle="#password_confirmation"
                    aria-label="Tampilkan password"
                >Lihat</button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
@endsection
