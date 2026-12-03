<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitPembayaranRequest extends FormRequest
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
        return [
            'referensi_pembayaran' => ['required', 'string', 'min:4', 'max:100'],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'referensi_pembayaran.required' => 'Nama pengirim / nomor referensi transaksi wajib diisi.',
            'referensi_pembayaran.min' => 'Referensi pembayaran minimal 4 karakter.',
            'bukti_bayar.required' => 'Foto / tangkapan layar bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa file gambar (JPG, PNG, WEBP).',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 4 MB.',
        ];
    }
}
