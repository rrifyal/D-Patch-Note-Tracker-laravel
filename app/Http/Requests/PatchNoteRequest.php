<?php

namespace App\Http\Requests;

use App\Models\GameChange;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        foreach (['version', 'title'] as $field) {
            if (is_string($this->input($field))) {
                $data[$field] = trim($this->input($field));
            }
        }

        foreach (['summary', 'content'] as $field) {
            if (is_string($this->input($field))) {
                $value = trim($this->input($field));
                $data[$field] = $value === '' ? null : $value;
            }
        }

        if ($this->has('changes') && is_array($this->input('changes'))) {
            $changes = [];

            foreach ($this->input('changes') as $index => $row) {
                if (! is_array($row)) {
                    $changes[$index] = $row;

                    continue;
                }

                if (isset($row['title']) && is_string($row['title'])) {
                    $row['title'] = trim($row['title']);
                }

                if (isset($row['description']) && is_string($row['description'])) {
                    $row['description'] = trim($row['description']);
                }

                $changes[$index] = $row;
            }

            $data['changes'] = $changes;
        }

        $this->merge($data);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'version' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'release_date' => ['required', 'date_format:Y-m-d'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'string', 'max:20000'],
            'changes' => ['nullable', 'array', 'max:100'],
            'changes.*.id' => ['nullable', 'integer'],
            'changes.*.category' => ['required', 'string', Rule::in(GameChange::CATEGORIES)],
            'changes.*.title' => ['nullable', 'string', 'max:255'],
            'changes.*.description' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'game_id.required' => 'Game wajib dipilih.',
            'game_id.integer' => 'Game yang dipilih tidak valid.',
            'game_id.exists' => 'Game yang dipilih tidak ditemukan.',
            'version.required' => 'Versi wajib diisi.',
            'version.max' => 'Versi maksimal 50 karakter.',
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'release_date.required' => 'Tanggal rilis wajib diisi.',
            'release_date.date_format' => 'Format tanggal rilis tidak valid (gunakan YYYY-MM-DD).',
            'summary.max' => 'Ringkasan maksimal 2000 karakter.',
            'content.max' => 'Isi patch note maksimal 20000 karakter.',
            'changes.array' => 'Data perubahan tidak valid.',
            'changes.max' => 'Maksimal 100 perubahan per patch note.',
            'changes.*.id.integer' => 'ID perubahan tidak valid.',
            'changes.*.category.required' => 'Kategori perubahan wajib dipilih.',
            'changes.*.category.in' => 'Kategori perubahan tidak valid.',
            'changes.*.title.max' => 'Target perubahan maksimal 255 karakter.',
            'changes.*.description.required' => 'Deskripsi perubahan wajib diisi.',
            'changes.*.description.max' => 'Deskripsi perubahan maksimal 2000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'game_id' => 'game',
            'version' => 'versi',
            'title' => 'judul',
            'release_date' => 'tanggal rilis',
            'summary' => 'ringkasan',
            'content' => 'isi patch note',
            'changes' => 'perubahan',
            'changes.*.category' => 'kategori perubahan',
            'changes.*.title' => 'target perubahan',
            'changes.*.description' => 'deskripsi perubahan',
        ];
    }
}
