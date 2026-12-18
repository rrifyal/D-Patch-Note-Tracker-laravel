<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        foreach (['name', 'genre', 'developer', 'cover_url'] as $field) {
            if (is_string($this->input($field))) {
                $data[$field] = trim($this->input($field));
            }
        }

        if (is_string($this->input('description'))) {
            $data['description'] = trim($this->input('description'));
        }

        foreach (['genre', 'developer', 'description', 'cover_url'] as $nullable) {
            if (array_key_exists($nullable, $data) && $data[$nullable] === '') {
                $data[$nullable] = null;
            }
        }

        $this->merge($data);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:100'],
            'developer' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_url' => ['nullable', 'url:http,https', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama game wajib diisi.',
            'name.max' => 'Nama game maksimal 255 karakter.',
            'genre.max' => 'Genre maksimal 100 karakter.',
            'developer.max' => 'Developer maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'cover_url.url' => 'URL cover harus berupa alamat http atau https yang valid.',
            'cover_url.max' => 'URL cover maksimal 2048 karakter.',
        ];
    }
}
