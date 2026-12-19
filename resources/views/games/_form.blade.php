@php($isEdit = $game->exists)

@if ($errors->any())
    <div class="alert alert-error mb-4" role="alert">
        Periksa kembali isian formulir. {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('games.update', $game) : route('games.store') }}" class="form-card" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field field-full">
            <label for="name">Nama game <span class="req">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $game->name) }}"
                class="input @error('name') is-invalid @enderror"
                placeholder="Contoh: Mobile Legends: Bang Bang"
                maxlength="255"
                autofocus
                required
            >
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="genre">Genre</label>
            <input
                type="text"
                id="genre"
                name="genre"
                value="{{ old('genre', $game->genre) }}"
                class="input @error('genre') is-invalid @enderror"
                placeholder="Contoh: MOBA"
                maxlength="100"
            >
            @error('genre')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="developer">Developer</label>
            <input
                type="text"
                id="developer"
                name="developer"
                value="{{ old('developer', $game->developer) }}"
                class="input @error('developer') is-invalid @enderror"
                placeholder="Contoh: Moonton"
                maxlength="255"
            >
            @error('developer')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="cover_url">URL cover</label>
            <input
                type="text"
                inputmode="url"
                id="cover_url"
                name="cover_url"
                value="{{ old('cover_url', $game->cover_url) }}"
                class="input @error('cover_url') is-invalid @enderror"
                placeholder="https://contoh.com/cover.jpg atau /images/games/logo.svg"
                maxlength="2048"
            >
            <p class="field-hint">Opsional. Alamat gambar http/https, atau path lokal di <code>/images/...</code> (mis. logo game bawaan). Ditampilkan di halaman detail game.</p>
            @error('cover_url')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="description">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                maxlength="2000"
                class="input @error('description') is-invalid @enderror"
                placeholder="Deskripsi singkat tentang game..."
            >{{ old('description', $game->description) }}</textarea>
            @error('description')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Perbarui Game' : 'Simpan Game' }}</button>
        <a href="{{ $isEdit ? route('games.show', $game) : route('games.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
