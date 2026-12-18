@php
    $isEdit = $patchNote->exists;
    $categoryLabels = \App\Models\GameChange::LABELS;

    $selectedGame = (string) old('game_id', $selectedGameId ?: $patchNote->game_id);
    if ($selectedGame === '0') {
        $selectedGame = '';
    }

    $oldChanges = old('changes');
    if ($oldChanges === null) {
        $oldChanges = $isEdit
            ? $patchNote->changes->map(fn ($change) => [
                'id' => $change->id,
                'category' => $change->category,
                'title' => $change->title ?? '',
                'description' => $change->description,
            ])->all()
            : [];
    }

    if (! is_array($oldChanges) || count($oldChanges) === 0) {
        $oldChanges = [
            ['category' => 'buff', 'title' => '', 'description' => ''],
        ];
    }

    $nextIndex = 0;
    foreach (array_keys($oldChanges) as $key) {
        if (is_numeric($key)) {
            $nextIndex = max($nextIndex, (int) $key + 1);
        }
    }
@endphp

@if ($errors->any())
    <div class="alert alert-error mb-4" role="alert">
        Periksa kembali isian formulir. {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('patch-notes.update', $patchNote) : route('patch-notes.store') }}" class="form-card" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="game_id">Game <span class="req">*</span></label>
            <select id="game_id" name="game_id" class="input @error('game_id') is-invalid @enderror" required>
                <option value="">Pilih game</option>
                @foreach ($games as $game)
                    <option value="{{ $game->id }}" @selected($selectedGame === (string) $game->id)>{{ $game->name }}</option>
                @endforeach
            </select>
            @error('game_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="version">Versi <span class="req">*</span></label>
            <input
                type="text"
                id="version"
                name="version"
                value="{{ old('version', $patchNote->version) }}"
                class="input mono @error('version') is-invalid @enderror"
                placeholder="Contoh: 1.9.20"
                maxlength="50"
                required
            >
            @error('version')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="title">Judul <span class="req">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $patchNote->title) }}"
                class="input @error('title') is-invalid @enderror"
                placeholder="Contoh: Penyesuaian Assassin dan Perbaikan Rank"
                maxlength="255"
                required
            >
            @error('title')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="release_date">Tanggal rilis <span class="req">*</span></label>
            <input
                type="date"
                id="release_date"
                name="release_date"
                value="{{ old('release_date', $patchNote->release_date?->format('Y-m-d')) }}"
                class="input mono @error('release_date') is-invalid @enderror"
                required
            >
            @error('release_date')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="summary">Ringkasan</label>
            <textarea
                id="summary"
                name="summary"
                rows="3"
                maxlength="2000"
                class="input @error('summary') is-invalid @enderror"
                placeholder="Ringkasan singkat isi patch..."
            >{{ old('summary', $patchNote->summary) }}</textarea>
            @error('summary')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="content">Isi patch note</label>
            <textarea
                id="content"
                name="content"
                rows="6"
                maxlength="20000"
                class="input @error('content') is-invalid @enderror"
                placeholder="Penjelasan lengkap mengenai patch ini..."
            >{{ old('content', $patchNote->content) }}</textarea>
            @error('content')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="changes-section" data-changes data-next-index="{{ $nextIndex }}">
        <div class="changes-head">
            <div>
                <h2 class="section-title">Perubahan</h2>
                <p class="section-sub">Catat setiap perubahan: kategori buff, nerf, fix, atau fitur baru beserta target dan deskripsinya.</p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" data-change-add>Tambah Perubahan</button>
        </div>

        @error('changes')
            <p class="field-error mt-2">{{ $message }}</p>
        @enderror

        <div data-change-rows>
            @foreach ($oldChanges as $index => $row)
                @include('patch-notes._change-row', [
                    'index' => $index,
                    'row' => is_array($row) ? $row : [],
                    'rowId' => is_array($row) && isset($row['id']) && $row['id'] !== '' ? (string) $row['id'] : '',
                    'number' => $loop->iteration,
                ])
            @endforeach
        </div>

        <template data-change-template>
            @include('patch-notes._change-row', [
                'index' => '__INDEX__',
                'row' => ['category' => 'buff', 'title' => '', 'description' => ''],
                'rowId' => '',
                'number' => '',
            ])
        </template>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Perbarui Patch Note' : 'Simpan Patch Note' }}</button>
        <a href="{{ $isEdit ? route('patch-notes.show', $patchNote) : route('patch-notes.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
