<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kategori = $this->route('kategori');

        return [
            'nama_kategori' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('kategori_produk', 'nama_kategori')->ignore($kategori),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'ikon' => ['required', 'string', 'max:60'],
            'warna_badge' => ['required', 'string', 'max:30'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.min' => 'Nama kategori minimal 3 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
            'ikon.required' => 'Ikon kategori wajib dipilih.',
            'warna_badge.required' => 'Warna badge wajib diisi.',
            'urutan.required' => 'Urutan tampil wajib diisi.',
            'urutan.integer' => 'Urutan tampil harus berupa angka.',
        ];
    }
}
