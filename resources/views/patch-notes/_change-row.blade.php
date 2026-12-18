@php
    $rowCategory = in_array($row['category'] ?? '', array_keys($categoryLabels), true) ? $row['category'] : 'buff';
@endphp

<div class="change-row" data-change-row>
    <div class="change-row-head">
        <span class="change-row-num" data-change-num>Perubahan {{ $number }}</span>
        <button type="button" class="btn btn-ghost btn-sm" data-change-remove>Hapus</button>
    </div>

    <div class="change-row-grid">
        <div class="field">
            <label for="change-{{ $index }}-category">Kategori <span class="req">*</span></label>
            <select
                id="change-{{ $index }}-category"
                name="changes[{{ $index }}][category]"
                class="input @error('changes.'.$index.'.category') is-invalid @enderror"
            >
                @foreach ($categoryLabels as $key => $label)
                    <option value="{{ $key }}" @selected($rowCategory === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('changes.'.$index.'.category')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="change-{{ $index }}-title">Target / judul perubahan</label>
            <input
                type="text"
                id="change-{{ $index }}-title"
                name="changes[{{ $index }}][title]"
                value="{{ $row['title'] ?? '' }}"
                class="input @error('changes.'.$index.'.title') is-invalid @enderror"
                placeholder="Contoh: Ling"
                maxlength="255"
            >
            @error('changes.'.$index.'.title')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-desc">
            <label for="change-{{ $index }}-description">Deskripsi perubahan <span class="req">*</span></label>
            <textarea
                id="change-{{ $index }}-description"
                name="changes[{{ $index }}][description]"
                rows="2"
                maxlength="2000"
                class="input @error('changes.'.$index.'.description') is-invalid @enderror"
                placeholder="Jelaskan perubahan yang terjadi..."
                required
            >{{ $row['description'] ?? '' }}</textarea>
            @error('changes.'.$index.'.description')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($rowId !== '')
        <input type="hidden" name="changes[{{ $index }}][id]" value="{{ $rowId }}">
    @endif
</div>
