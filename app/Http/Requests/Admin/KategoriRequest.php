<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses admin sudah dijaga middleware di route
    }

    protected function prepareForValidation(): void
    {
        // buang spasi di awal/akhir supaya "Oli " dan "Oli" dianggap sama
        $this->merge(['nama' => trim((string) $this->input('nama'))]);
    }

    public function rules(): array
    {
        $kategori = $this->route('kategori'); // null saat tambah, model saat ubah

        return [
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('kategoris', 'nama')->ignore($kategori),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => __('kategori.nama'),
            'deskripsi' => __('kategori.deskripsi'),
            'status' => __('kategori.status'),
        ];
    }
}