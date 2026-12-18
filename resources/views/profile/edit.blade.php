@extends('layouts.app')

@section('title', 'Profile')
@section('topbar', 'Profile')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Profile</h1>
            <p class="page-subtitle">Kelola informasi akun Anda.</p>
        </div>
    </div>

    <div class="card profile-card">
        <div class="profile-identity">
            <div class="profile-id">
                <span class="profile-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <div>
                    <p class="profile-name">{{ $user->name }}</p>
                    <p class="profile-email">{{ $user->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
            </form>
        </div>

        @if ($errors->any())
            <div class="alert alert-error mb-4" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" novalidate>
            @csrf
            @method('PATCH')

            <div class="form-grid">
                <div class="field field-full">
                    <label for="email">Email</label>
                    <input type="email" id="email" value="{{ $user->email }}" class="input" readonly disabled>
                    <p class="field-hint">Email adalah identitas akun dan tidak dapat diubah di halaman ini.</p>
                </div>

                <div class="field field-full">
                    <label for="name">Nama tampilan <span class="req">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="input @error('name') is-invalid @enderror"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <p class="field-hint mt-3">Bergabung sejak <span class="mono">{{ $user->created_at?->locale('id')->translatedFormat('d F Y') }}</span></p>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
