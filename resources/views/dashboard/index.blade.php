@extends('layouts.dashboard')

@section('title', 'Ringkasan Dashboard — by.kaylaaa E.Craft')
@section('header', 'Ringkasan Operasional Toko')

@section('content')
<div class="space-y-6">
    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase">Total Pendapatan Lunas</p>
            <p class="text-2xl font-bold text-[#0F3325] mt-2">{{ \App\Support\Format::rupiah($totalPendapatan) }}</p>
            <p class="text-xs text-emerald-700 mt-1">Pembayaran terverifikasi</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase">Total Pesanan</p>
            <p class="text-2xl font-bold text-[#0F3325] mt-2">{{ number_format($totalPesanan) }}</p>
            <p class="text-xs text-amber-700 mt-1">{{ $pesananPerluVerifikasi }} menunggu verifikasi bayar</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase">Produk Aktif</p>
            <p class="text-2xl font-bold text-[#0F3325] mt-2">{{ number_format($totalProdukAktif) }}</p>
            <p class="text-xs text-gray-500 mt-1">Siap dijual di katalog</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase">Pelanggan &amp; Rating</p>
            <p class="text-2xl font-bold text-[#0F3325] mt-2">{{ number_format($totalPelanggan) }} Pelanggan</p>
            <p class="text-xs text-amber-600 mt-1">★ {{ number_format($rataRating, 2) }} / 5.00 rata-rata</p>
        </div>
    </div>

    {{-- Charts / Breakdown Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
            <h2 class="font-serif text-lg font-bold text-[#0F3325]">Distribusi Status Pesanan</h2>
            <div class="space-y-3">
                @foreach (\App\Models\Pesanan::statusLabels() as $key => $label)
                    @php
                        $count = $statusBreakdown[$key] ?? 0;
                        $pct = $totalPesanan > 0 ? round(($count / $totalPesanan) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs font-medium mb-1">
                            <span>{{ $label }}</span>
                            <span>{{ $count }} pesanan ({{ $pct }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-[#F6F4EE] rounded-full overflow-hidden">
                            <div class="h-full bg-[#0F3325] rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
            <h2 class="font-serif text-lg font-bold text-[#0F3325]">Produk per Kategori</h2>
            <div class="space-y-3">
                @foreach ($kategoriStats as $kat)
                    @php
                        $maxProduk = max(1, (int) $kategoriStats->max('produk_count'));
                        $pct = round(($kat->produk_count / $maxProduk) * 100);
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs font-medium mb-1">
                            <span>{{ $kat->nama_kategori }}</span>
                            <span>{{ $kat->produk_count }} produk</span>
                        </div>
                        <div class="w-full h-2.5 bg-[#F6F4EE] rounded-full overflow-hidden">
                            <div class="h-full bg-[#164835] rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Orders & Low Stock --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Pesanan Terbaru</h2>
                <a href="{{ route('dashboard.pesanan.index') }}" class="text-xs font-semibold text-[#0F3325] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-[#F0ECE1] text-xs uppercase text-gray-400">
                            <th class="py-2 pr-3">Kode</th>
                            <th class="py-2 pr-3">Pelanggan</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2 pr-3">Status</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6F4EE]">
                        @forelse ($pesananTerbaru as $ord)
                            <tr>
                                <td class="py-3 pr-3 font-semibold text-[#0F3325]">{{ $ord->kode_pesanan }}</td>
                                <td class="py-3 pr-3">{{ $ord->pelanggan?->nama_lengkap }}</td>
                                <td class="py-3 pr-3 font-semibold">{{ \App\Support\Format::rupiah($ord->total_harga) }}</td>
                                <td class="py-3 pr-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#E8EFEA] text-[#0F3325]">
                                        {{ $ord->labelStatus() }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <a href="{{ route('dashboard.pesanan.show', $ord) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Peringatan Stok (&le; 10)</h2>
                <a href="{{ route('dashboard.produk.index') }}" class="text-xs font-semibold text-[#0F3325] hover:underline">Stok</a>
            </div>
            <div class="space-y-3">
                @forelse ($stokMenipis as $p)
                    <div class="flex items-center justify-between gap-2 bg-[#FAF8F2] p-3 rounded-xl border border-[#ECE8DE]">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#162920] truncate">{{ $p->nama_produk }}</p>
                            <p class="text-[11px] text-gray-500">{{ $p->kategori?->nama_kategori }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $p->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $p->stok }} pcs
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500">Semua stok produk aman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
