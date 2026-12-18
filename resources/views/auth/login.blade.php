@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="auth-heading">Masuk</h1>
    <p class="auth-lead">Gunakan akun Anda untuk mengelola patch note game.</p>

    @if ($errors->any())
        <div class="alert alert-error mt-4" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="email">Email <span class="req">*</span></label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                autofocus
                placeholder="nama@email.com"
                class="input @error('email') is-invalid @enderror"
                aria-describedby="@error('email') email-error @enderror"
                required
            >
            @error('email')
                <p class="field-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password <span class="req">*</span></label>
            <div class="password-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="input @error('password') is-invalid @enderror"
                    aria-describedby="@error('password') password-error @enderror"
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
                <p class="field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="checkbox-row">
            <label class="checkbox-label" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    @if ($showDemo)
        <section class="demo-box" aria-label="Akun demo">
            <div class="demo-box-head">
                <p class="demo-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="4.5"/><path d="M10.7 12.3L20 3"/><path d="M16 7l3 3"/><path d="M19 4l2 2"/></svg>
                    Akun demo
                </p>
                <button
                    type="button"
                    class="btn btn-secondary btn-sm"
                    data-fill-demo
                    data-demo-email="{{ $demoEmail }}"
                    data-demo-password="{{ $demoPassword }}"
                >Isi Akun Demo</button>
            </div>
            <dl class="demo-dl">
                <dt>Email</dt>
                <dd>{{ $demoEmail }}</dd>
                <dt>Password</dt>
                <dd>{{ $demoPassword }}</dd>
            </dl>
            <p class="demo-note">Khusus demo UAS. Tekan &ldquo;Isi Akun Demo&rdquo; lalu klik Masuk.</p>
        </section>
    @endif

    <p class="auth-switch">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar</a></p>
@endsection
