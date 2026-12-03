<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProdukRequest extends FormRequest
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
        $produk = $this->route('produk');
        $isCreate = $produk === null;

        return [
            'kategori_id' => ['required', 'exists:kategori_produk,id'],
            'kode_produk' => [
                'required',
                'string',
                'max:40',
                Rule::unique('produk', 'kode_produk')->ignore($produk),
            ],
            'nama_produk' => ['required', 'string', 'min:4', 'max:180'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:5000'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'harga_diskon' => ['nullable', 'integer', 'min:1000', 'lt:harga'],
            'stok' => ['required', 'integer', 'min:0', 'max:99999'],
            'berat_gram' => ['required', 'integer', 'min:50', 'max:50000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'foto_utama' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'foto_tambahan.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori produk wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan oleh produk lain.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.min' => 'Nama produk minimal 4 karakter.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'deskripsi.min' => 'Deskripsi produk minimal 10 karakter.',
            'harga.required' => 'Harga normal wajib diisi.',
            'harga.integer' => 'Harga normal harus berupa angka bulat (Rupiah).',
            'harga.min' => 'Harga normal minimal Rp 1.000.',
            'harga_diskon.integer' => 'Harga promo harus berupa angka bulat.',
            'harga_diskon.lt' => 'Harga promo harus lebih rendah dari harga normal.',
            'stok.required' => 'Stok produk wajib diisi.',
            'stok.min' => 'Stok produk tidak boleh kurang dari 0.',
            'berat_gram.required' => 'Berat produk (gram) wajib diisi.',
            'foto_utama.required' => 'Foto utama produk wajib diunggah saat membuat produk baru.',
            'foto_utama.image' => 'File foto utama harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_utama.max' => 'Ukuran foto utama maksimal 4 MB.',
            'foto_tambahan.*.image' => 'Setiap foto tambahan harus berupa gambar.',
        ];
    }
}
