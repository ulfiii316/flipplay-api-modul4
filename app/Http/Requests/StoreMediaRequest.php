<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $required = $isPatch ? 'sometimes' : 'required';

        return [
            'title' => [
                $required, 'string', 'max:255',
                // unique, tapi abaikan media yang sedang diedit (untuk PATCH)
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'type' => [$required, Rule::in(['movie', 'song'])],
            'genre' => [$required, 'string', 'max:100'],
            'year' => [$required, 'integer', 'min:1800', 'max:' . (date('Y') + 1)],
            'creator' => [$required, 'string', 'max:255'],
            'duration_seconds' => [$required, 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah ada',
            'type.required' => 'Jenis media wajib diisi',
            'type.in' => 'Jenis media harus movie atau song',
            'genre.required' => 'Genre wajib diisi',
            'year.required' => 'Tahun wajib diisi',
            'year.integer' => 'Tahun harus berupa angka',
            'creator.required' => 'Nama sutradara/artis wajib diisi',
            'duration_seconds.required' => 'Durasi (dalam detik) wajib diisi',
            'duration_seconds.min' => 'Durasi minimal 1 detik',
        ];
    }
}
