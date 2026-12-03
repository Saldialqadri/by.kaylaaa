<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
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
            'nama_penerima' => ['required', 'string', 'min:3', 'max:120'],
            'telepon_penerima' => ['required', 'string', 'min:9', 'max:30'],
            'alamat_pengiriman' => ['required', 'string', 'min:10', 'max:500'],
            'kota_pengiriman' => ['required', 'string', 'min:3', 'max:100'],
            'catatan_pembeli' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => [
                'required',
                Rule::in([Pembayaran::METODE_QRIS, Pembayaran::METODE_TRANSFER, Pembayaran::METODE_COD]),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.min' => 'Nama penerima minimal 3 karakter.',
            'telepon_penerima.required' => 'Nomor WhatsApp / telepon penerima wajib diisi.',
            'telepon_penerima.min' => 'Nomor telepon penerima minimal 9 digit.',
            'alamat_pengiriman.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'alamat_pengiriman.min' => 'Alamat pengiriman terlalu singkat (minimal 10 karakter).',
            'kota_pengiriman.required' => 'Kota / Kabupaten tujuan wajib diisi.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ];
    }
}
