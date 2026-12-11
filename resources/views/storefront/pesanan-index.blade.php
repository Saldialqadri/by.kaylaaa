@extends('layouts.app')

@section('title', 'Pesanan Saya — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-bold text-[#0F3325]">Pesanan Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau status pesanan, lakukan pembayaran QRIS, dan cetak invoice Anda.</p>
        </div>
        <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-[#0F3325] text-white text-sm font-semibold px-5 py-2.5 rounded-full">
            + Belanja Buket Lagi
        </a>
    </div>

    {{-- Customer Order Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-4">
            <p class="text-xs text-gray-500">Total Pesanan</p>
            <p class="text-2xl font-bold text-[#0F3325] mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-4">
            <p class="text-xs text-gray-500">Menunggu Pembayaran</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['menunggu'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-4">
            <p class="text-xs text-gray-500">Sedang Diproses / Dikirim</p>
            <p class="text-2xl font-bold text-blue-700 mt-1">{{ $summary['diproses'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-4">
            <p class="text-xs text-gray-500">Pesanan Selesai</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $summary['selesai'] }}</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form action="{{ route('pelanggan.pesanan.index') }}" method="GET" class="bg-white rounded-2xl border border-[#ECE8DE] p-4 flex flex-wrap gap-3 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan (ORD-...)..." class="flex-1 min-w-[200px] bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
        <select name="status" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm focus:outline-none">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Pesanan::statusLabels() as $val => $label)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-5 py-2 rounded-xl cursor-pointer">Filter</button>
    </form>

    {{-- Orders List --}}
    <div class="space-y-4">
        @forelse ($pesananList as $pesanan)
            <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0ECE1] pb-3">
                    <div>
                        <span class="font-bold text-[#0F3325]">{{ $pesanan->kode_pesanan }}</span>
                        <span class="text-xs text-gray-500 ml-2">{{ \App\Support\Format::tanggal($pesanan->tanggal_pesanan) }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                Dibatalkan
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#F6F4EE] border border-[#E2DDD0] text-[#0F3325]">
                                {{ strtoupper(str_replace('_', ' ', $pesanan->pembayaran?->metode_pembayaran ?? '-')) }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#E8EFEA] text-[#0F3325]">
                                {{ $pesanan->labelStatus() }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $pesanan->pembayaran?->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $pesanan->pembayaran?->labelStatus() ?? '-' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 text-sm">
                        @foreach ($pesanan->detailPesanan as $det)
                            <p class="text-gray-700">{{ $det->nama_produk_snapshot }} &times; {{ $det->jumlah }}</p>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Total Belanja</p>
                            <p class="text-base font-bold text-[#0F3325]">{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</p>
                        </div>
                        <a href="{{ route('pelanggan.pesanan.show', $pesanan) }}" class="bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold px-4 py-2.5 rounded-full transition">
                            Lihat Detail
                        </a>
                        <a href="{{ route('pelanggan.pesanan.invoice', $pesanan) }}" target="_blank" class="border border-[#E2DDD0] hover:border-[#0F3325] text-[#0F3325] text-xs font-semibold px-4 py-2.5 rounded-full transition">
                            Cetak Invoice
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-[#ECE8DE] p-10 text-center text-sm text-gray-500">
                Belum ada riwayat pesanan.
            </div>
        @endforelse
    </div>

    {{ $pesananList->links() }}
</div>
@endsection
