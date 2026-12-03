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
        @php
            $steps = [
                'menunggu_pembayaran' => 'Menunggu Bayar',
                'diproses' => 'Diproses',
                'dikirim' => 'Dikirim',
                'selesai' => 'Selesai',
            ];
            $keys = array_keys($steps);
            $currentIndex = array_search($pesanan->status_pesanan, $keys, true);
        @endphp

        <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0ECE1] pb-4">
                <div>
                    <p class="text-xs text-gray-500">Nomor Order</p>
                    <h2 class="text-lg font-bold text-[#0F3325]">{{ $pesanan->kode_pesanan }}</h2>
                    <p class="text-xs text-gray-500">{{ \App\Support\Format::tanggal($pesanan->tanggal_pesanan) }}</p>
                </div>
                <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#E8EFEA] text-[#0F3325]">
                    {{ $pesanan->labelStatus() }}
                </span>
            </div>

            @if ($pesanan->status_pesanan === 'dibatalkan')
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm font-medium">
                    Pesanan ini telah dibatalkan.
                </div>
            @elseif ($pesanan->status_pesanan === 'selesai')
                <div class="bg-[#E8F3EC] border border-[#0F3325]/25 text-[#0F3325] p-4 rounded-xl text-sm font-bold">
                    Pesanan Selesai — Terima kasih telah berbelanja di by.kaylaaa E.Craft.
                </div>
            @else
                <div class="flex flex-wrap gap-3">
                    @foreach ($steps as $key => $label)
                        @php $idx = array_search($key, $keys, true); @endphp
                        @if ($currentIndex !== false && $idx <= $currentIndex)
                            <div class="flex-1 min-w-[140px] rounded-2xl p-3.5 border {{ $idx === $currentIndex ? 'bg-[#0F3325] text-white border-[#0F3325]' : 'bg-[#E8EFEA] text-[#0F3325] border-[#D0DFD5]' }}">
                                <p class="text-[11px] font-semibold opacity-80">Tahap {{ $idx + 1 }}</p>
                                <p class="text-xs font-bold mt-0.5">{{ $label }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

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
        </div>
    @endif
</div>
@endsection
