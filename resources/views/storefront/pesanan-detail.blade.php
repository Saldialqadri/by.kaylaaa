@extends('layouts.app')

@section('title', 'Detail Pesanan — by.kaylaaa E.Craft')

@section('content')
@php
    $isLunas = $pesanan->pembayaran?->status_pembayaran === \App\Models\Pembayaran::STATUS_LUNAS;
    $isCod = $pesanan->pembayaran?->metode_pembayaran === \App\Models\Pembayaran::METODE_COD;
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pelanggan.pesanan.index') }}" class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white border border-[#E2DDD0] hover:border-[#0F3325] text-xs font-semibold text-[#0F3325] transition">
                &larr; Kembali ke Pesanan Saya
            </a>
            @if ($isLunas || $isCod)
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0F3325] mt-3">Nomor Order: {{ $pesanan->kode_pesanan }}</h1>
            @else
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0F3325] mt-3">Detail Tagihan Pembayaran</h1>
                <p class="text-xs text-amber-700 mt-0.5">Nomor order akan muncul otomatis setelah pembayaran berhasil diverifikasi.</p>
            @endif
            <p class="text-xs text-gray-500 mt-0.5">Tanggal pesan: {{ \App\Support\Format::tanggal($pesanan->tanggal_pesanan) }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($isLunas || $isCod)
                <a href="{{ route('pelanggan.pesanan.invoice', $pesanan) }}" target="_blank" class="bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold px-5 py-2.5 rounded-full transition">
                    Cetak Invoice
                </a>
            @endif
            @if (in_array($pesanan->status_pesanan, [\App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Pesanan::STATUS_DIPROSES], true))
                @if ($isCod)
                    <button type="button" onclick="document.getElementById('cancel-modal-customer').classList.remove('hidden')" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2.5 rounded-full transition cursor-pointer shadow-xs">
                        Batalkan Pesanan
                    </button>
                @else
                    <button type="button" disabled class="bg-gray-100 text-gray-400 text-xs font-semibold px-4 py-2.5 rounded-full border border-gray-200 opacity-60 blur-[0.3px] cursor-not-allowed">
                        Batalkan Pesanan (Hanya COD)
                    </button>
                @endif
            @endif
        </div>
    </div>

    @php
        $isDibatalkan = $pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN;
        $isSelesai = $pesanan->status_pesanan === \App\Models\Pesanan::STATUS_SELESAI;
        $showAside = ! $isDibatalkan && ($isSelesai || empty($pesanan->pembayaran?->bukti_bayar));
    @endphp

    @if ($isDibatalkan)
        <div class="bg-red-50 border border-red-200 rounded-3xl p-6 space-y-2">
            <h2 class="font-serif text-lg font-bold text-red-800">Pesanan Telah Dibatalkan</h2>
            <p class="text-sm text-red-700">
                {{ $pesanan->pembayaran?->catatan_verifikasi ?: 'Pesanan ini telah dibatalkan.' }}
            </p>
        </div>
    @else
        <x-order-progress :pesanan="$pesanan" />
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Order Items & Shipping Info --}}
        <div class="{{ $isDibatalkan ? 'lg:col-span-3 max-w-3xl mx-auto w-full' : ($showAside ? 'lg:col-span-2 space-y-5' : 'lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6 items-start') }}">
            <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-bold text-[#0F3325]">Rincian Item Buket</h2>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#E8EFEA] text-[#0F3325]">
                        {{ $pesanan->labelStatus() }}
                    </span>
                </div>

                <div class="divide-y divide-[#F0ECE1]">
                    @foreach ($pesanan->detailPesanan as $detail)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $detail->produk?->fotoUtamaUrl() ?? asset('images/banners/katalog-buket.png') }}" alt="" class="w-16 h-16 rounded-xl bg-[#F5F3EE] object-contain p-1">
                                <div>
                                    <p class="font-semibold text-sm text-[#162920]">{{ $detail->nama_produk_snapshot }}</p>
                                    <p class="text-xs text-gray-500">{{ $detail->jumlah }} &times; {{ \App\Support\Format::rupiah($detail->harga_satuan) }}</p>
                                    @if ($detail->catatan_item)
                                        <p class="text-xs text-[#164835]">Catatan: {{ $detail->catatan_item }}</p>
                                    @endif
                                    @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_SELESAI && $detail->produk)
                                        <a href="{{ route('produk.show', $detail->produk->slug) }}" class="inline-block mt-1.5 px-3 py-1 rounded-full bg-[#E8EFEA] text-xs font-semibold text-[#0F3325] hover:bg-[#D5E4DA] transition">
                                            Beri Ulasan Produk
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <span class="font-bold text-sm text-[#0F3325]">{{ \App\Support\Format::rupiah($detail->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#F0ECE1] pt-3 space-y-1.5 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>{{ \App\Support\Format::rupiah($pesanan->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span>{{ $pesanan->ongkir === 0 ? 'Gratis' : \App\Support\Format::rupiah($pesanan->ongkir) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-[#0F3325] pt-1">
                        <span>Total Tagihan</span>
                        <span>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</span>
                    </div>
                </div>
            </div>

            @if (! $isDibatalkan)
                <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-2 text-sm">
                    <h2 class="font-serif text-lg font-bold text-[#0F3325]">Informasi Pengiriman</h2>
                    <p><strong>Penerima:</strong> {{ $pesanan->nama_penerima }} ({{ $pesanan->telepon_penerima }})</p>
                    <p><strong>Alamat:</strong> {{ $pesanan->alamat_pengiriman }}, {{ $pesanan->kota_pengiriman }}</p>
                    @if ($pesanan->catatan_pembeli)
                        <p><strong>Catatan Pembeli:</strong> {{ $pesanan->catatan_pembeli }}</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Payment / Completion Box --}}
        @if ($isSelesai)
        <aside class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-4 h-fit">
            <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-2xl p-5 space-y-2.5 text-xs text-[#0F3325]">
                <p class="font-bold text-base">Pesanan Telah Selesai</p>
                <p class="font-semibold text-sm text-emerald-800">Pembayaran Berhasil ({{ \App\Support\Format::rupiah($pesanan->total_harga) }})</p>
                <p>Metode: <strong>{{ $pesanan->pembayaran?->labelMetode() }}</strong></p>
                <p>Nomor Order: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
                <p class="text-[11px] text-[#0F3325]/80 pt-1">Terima kasih telah berbelanja di by.kaylaaa E.Craft!</p>
            </div>
        </aside>
        @elseif ($showAside)
        <aside class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-5 h-fit">
            <div class="space-y-1">
                <h2 class="font-serif text-xl font-bold text-[#0F3325]">Informasi Pembayaran</h2>
                <p class="text-xs text-gray-500">Kode Bayar: {{ $pesanan->pembayaran?->kode_pembayaran }}</p>
                <div class="pt-1">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $isLunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        Status: {{ $pesanan->pembayaran?->labelStatus() }}
                    </span>
                </div>
            </div>

            @if ($isLunas)
                <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-2xl p-4 space-y-2 text-xs text-[#0F3325]">
                    <p class="font-bold text-sm">Pembayaran Berhasil Diverifikasi</p>
                    <p>Metode: <strong>{{ $pesanan->pembayaran?->labelMetode() }}</strong></p>
                    <p>Nomor Order Resmi: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
                    @if ($pesanan->pembayaran?->verified_at)
                        <p>Diverifikasi pada: {{ \App\Support\Format::tanggal($pesanan->pembayaran->verified_at) }}</p>
                    @endif
                    @if ($pesanan->pembayaran?->catatan_verifikasi)
                        <p>Catatan: {{ $pesanan->pembayaran->catatan_verifikasi }}</p>
                    @endif
                </div>
            @else
                @if ($pesanan->pembayaran?->metode_pembayaran === 'qris')
                    <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-4 text-center space-y-2">
                        <p class="text-xs font-bold text-[#0F3325]">Scan QRIS Gopay Merchant</p>
                        <img src="{{ asset($pesanan->penjual?->qris_image ?? 'images/qris/qris-kaylaaa.jpeg') }}" alt="QRIS by.kaylaaa E.Craft" class="w-full max-w-[240px] mx-auto rounded-xl border border-[#E2DDD0]">
                        <p class="text-[11px] font-semibold text-[#162920]">{{ $pesanan->penjual?->nama_merchant_qris ?? 'SALDI ALQADRI SYAM, HIBUR' }}</p>
                        <p class="text-[10px] text-gray-500">NMID: {{ $pesanan->penjual?->nmid_qris ?? 'ID1026496253760' }}</p>
                    </div>
                @elseif ($pesanan->pembayaran?->metode_pembayaran === 'transfer_bank')
                    <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-4 text-xs space-y-1.5">
                        <p class="font-bold text-[#0F3325]">Rekening Transfer Resmi</p>
                        <p>Bank BCA: <strong>7890-1234-56</strong> a.n. Kayla Azzahra</p>
                        <p>Bank BRI: <strong>0045-0100-9876-501</strong> a.n. Kayla Azzahra</p>
                        <p class="text-gray-500 pt-1">Transfer tepat sebesar <strong>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</strong>.</p>
                    </div>
                @else
                    <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-4 text-xs text-gray-600">
                        Anda memilih metode <strong>COD (Bayar di Tempat)</strong>. Siapkan uang tunai sebesar <strong>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</strong> saat kurir tiba.
                    </div>
                @endif

                @if ($pesanan->pembayaran?->catatan_verifikasi)
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-xs text-blue-900">
                        <strong>Catatan Verifikasi:</strong> {{ $pesanan->pembayaran->catatan_verifikasi }}
                    </div>
                @endif

                @if ($pesanan->pembayaran?->bukti_bayar)
                    <div class="space-y-1.5">
                        <p class="text-xs font-semibold text-gray-600">Bukti Pembayaran Terkirim:</p>
                        <img src="{{ \App\Support\Format::imageUrl($pesanan->pembayaran->bukti_bayar) }}" alt="Bukti Pembayaran" class="w-full max-h-48 object-contain rounded-xl border border-[#E2DDD0] bg-[#FAF8F2]">
                        <p class="text-[11px] text-gray-500">Ref: {{ $pesanan->pembayaran->referensi_pembayaran }}</p>
                    </div>
                @endif

                @if ($pesanan->status_pesanan !== \App\Models\Pesanan::STATUS_DIBATALKAN
                    && $pesanan->pembayaran?->metode_pembayaran !== 'cod')
                    <form method="POST" action="{{ route('pelanggan.pesanan.pembayaran', $pesanan) }}" enctype="multipart/form-data" class="space-y-3 border-t border-[#F0ECE1] pt-4">
                        @csrf
                        <h3 class="text-sm font-bold text-[#0F3325]">Unggah Bukti Pembayaran</h3>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pengirim / No. Referensi *</label>
                            <input type="text" name="referensi_pembayaran" value="{{ old('referensi_pembayaran') }}" placeholder="Contoh: Siti Rahma / QRIS-9921" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Foto / Screenshot Bukti Bayar *</label>
                            <input type="file" name="bukti_bayar" accept="image/*" required class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E8EFEA] file:text-[#0F3325] file:font-semibold">
                        </div>
                        <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-2.5 rounded-full text-sm transition cursor-pointer">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                @endif
            @endif
        </aside>
        @endif
    </div>
</div>

@if ($isCod && in_array($pesanan->status_pesanan, [\App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Pesanan::STATUS_DIPROSES], true))
    <div id="cancel-modal-customer" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
        <div class="relative max-w-md w-full bg-white rounded-3xl border border-[#ECE8DE] p-6 shadow-2xl space-y-4" onclick="event.stopPropagation()">
            <div class="flex items-start justify-between gap-3 border-b border-[#F0ECE1] pb-3">
                <div>
                    <h3 class="font-serif text-lg font-bold text-[#0F3325]">Konfirmasi Pembatalan Pesanan</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Pesanan {{ $pesanan->kode_pesanan }} akan dibatalkan &amp; stok dikembalikan.</p>
                </div>
                <button type="button" onclick="document.getElementById('cancel-modal-customer').classList.add('hidden')" class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-xs font-semibold cursor-pointer">Tutup</button>
            </div>
            <form method="POST" action="{{ route('pelanggan.pesanan.cancel', $pesanan) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alasan Pembatalan *</label>
                    <textarea name="alasan_pembatalan" rows="3" required placeholder="Tuliskan alasan Anda membatalkan pesanan..." class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="document.getElementById('cancel-modal-customer').classList.add('hidden')" class="px-4 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#ECE8DE] text-xs font-semibold text-gray-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold cursor-pointer transition">Konfirmasi Batalkan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
