@extends('layouts.app')

@section('title', 'Lacak Pesanan — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 text-center space-y-4">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#164835]">Pelacakan Pesanan</p>
        <h1 data-split-words class="font-serif text-3xl font-bold text-[#0F3325]">Lacak Status Buket Anda</h1>
        <p class="text-sm text-gray-600 max-w-md mx-auto">Masukkan nomor order (<code class="bg-[#F6F4EE] px-1.5 py-0.5 rounded font-semibold">ORD-...</code>) untuk melihat progres pesanan Anda secara langsung.</p>

        <form action="{{ route('lacak-pesanan') }}" method="GET" class="flex flex-col sm:flex-row gap-2 max-w-lg mx-auto pt-2">
            <input type="text" name="kode" value="{{ $kode }}" placeholder="Masukkan nomor order ORD-..." class="flex-1 bg-[#F6F4EE] border border-[#E2DDD0] rounded-full px-5 py-3 text-sm focus:outline-none focus:border-[#0F3325]" required>
            <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white font-semibold px-7 py-3 rounded-full text-sm transition cursor-pointer">
                Lacak Sekarang
            </button>
        </form>
    </div>

    @if ($notFound)
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-5 text-sm text-center">
            Nomor order <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali penulisan kode pesanan Anda.
        </div>
    @endif

    @if ($pesanan !== null)
        @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
            <div class="bg-red-50 border border-red-200 rounded-3xl p-6 space-y-2">
                <h2 class="font-serif text-lg font-bold text-red-800">Pesanan Telah Dibatalkan</h2>
                <p class="text-sm text-red-700">
                    {{ $pesanan->pembayaran?->catatan_verifikasi ?: 'Pesanan ini telah dibatalkan.' }}
                </p>
            </div>
        @else
            <x-order-progress :pesanan="$pesanan" />
        @endif

        @if (! in_array($pesanan->status_pesanan, [\App\Models\Pesanan::STATUS_SELESAI, \App\Models\Pesanan::STATUS_DIBATALKAN], true))
            @php
                $metode = $pesanan->pembayaran?->metode_pembayaran;
                $isLunas = $pesanan->pembayaran?->status_pembayaran === \App\Models\Pembayaran::STATUS_LUNAS;
            @endphp
            <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0ECE1] pb-4">
                    <div>
                        <p class="text-xs text-gray-500">Nomor Order</p>
                        <h2 class="text-lg font-bold text-[#0F3325]">{{ $pesanan->kode_pesanan }}</h2>
                        <p class="text-xs text-gray-500">{{ \App\Support\Format::tanggal($pesanan->tanggal_pesanan) }}</p>
                    </div>
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#F6F4EE] border border-[#E2DDD0] text-[#0F3325]">
                        {{ $pesanan->pembayaran?->labelMetode() ?? '-' }}
                    </span>
                </div>

                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-[#0F3325]">Ringkasan Item</h3>
                    @foreach ($pesanan->detailPesanan as $detail)
                        <div class="flex items-center justify-between text-sm bg-[#FAF8F2] rounded-xl p-3">
                            <span>{{ $detail->nama_produk_snapshot }} &times; {{ $detail->jumlah }}</span>
                            <span class="font-semibold text-[#0F3325]">{{ \App\Support\Format::rupiah($detail->subtotal) }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-2 border-t border-[#F0ECE1] text-base font-bold text-[#0F3325]">
                        <span>Total Pembayaran ({{ $pesanan->pembayaran?->labelStatus() ?? '-' }})</span>
                        <span>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</span>
                    </div>
                </div>

                @if ($metode === 'cod')
                    <div class="bg-[#FAF8F2] border border-[#E2DDD0] rounded-2xl p-4 text-xs text-[#0F3325]">
                        <strong>COD (Bayar di Tempat):</strong> Siapkan uang tunai sebesar <strong>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</strong> ketika kurir telah tiba.
                    </div>
                @elseif ($metode === 'qris')
                    <div class="bg-[#FAF8F2] border border-[#E2DDD0] rounded-2xl p-4 text-xs text-[#0F3325]">
                        @if ($isLunas)
                            <strong>Pembayaran QRIS Lunas:</strong> Pembayaran Anda telah diverifikasi.
                        @else
                            <strong>Pembayaran QRIS:</strong> Silakan selesaikan pembayaran QRIS dan unggah bukti pembayaran pada halaman detail pesanan.
                        @endif
                    </div>
                @elseif ($metode === 'transfer_bank')
                    <div class="bg-[#FAF8F2] border border-[#E2DDD0] rounded-2xl p-4 text-xs text-[#0F3325]">
                        @if ($isLunas)
                            <strong>Pembayaran Transfer Bank Lunas:</strong> Pembayaran Anda telah diverifikasi.
                        @else
                            <strong>Pembayaran Transfer Bank:</strong> Silakan transfer sesuai nominal dan unggah bukti transfer pada halaman detail pesanan.
                        @endif
                    </div>
                @endif
            </div>
        @endif
    @endif
</div>
@endsection
