@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan — Dashboard')
@section('header', 'Laporan & Rekap Data Penjualan')

@section('content')
<div class="space-y-6">
    {{-- Filter & Export Actions --}}
    <div class="no-print bg-white rounded-2xl border border-[#ECE8DE] p-5 flex flex-wrap items-end justify-between gap-4">
        <form action="{{ route('dashboard.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Pembukuan Bulan</label>
                <input type="month" name="bulan" value="{{ request('bulan') }}" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Status Pesanan</label>
                <select name="status_pesanan" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pesanan::statusLabels() as $k => $lbl)
                        <option value="{{ $k }}" @selected(request('status_pesanan') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Status Bayar</label>
                <select name="status_pembayaran" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pembayaran::statusLabels() as $k => $lbl)
                        <option value="{{ $k }}" @selected(request('status_pembayaran') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-5 py-2 rounded-xl cursor-pointer">Tampilkan</button>
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard.laporan.export', request()->query()) }}" class="bg-[#E8EFEA] hover:bg-[#D5E4DA] text-[#0F3325] text-xs font-semibold px-4 py-2.5 rounded-full transition">
                Ekspor CSV / Excel
            </a>
            <button type="button" onclick="window.print()" class="bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold px-4 py-2.5 rounded-full transition cursor-pointer">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Print Header --}}
    <div class="hidden print:block text-center border-b pb-4">
        <h2 class="text-xl font-bold">Laporan Penjualan by.kaylaaa E.Craft</h2>
        <p class="text-xs">Dicetak pada {{ now()->format('d M Y H:i') }}</p>
    </div>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5 print-clean">
            <p class="text-xs text-gray-500">Total Omzet Lunas</p>
            <p class="text-xl sm:text-2xl font-bold text-[#0F3325] mt-1">{{ \App\Support\Format::rupiah($totalOmzetLunas) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5 print-clean">
            <p class="text-xs text-gray-500">Jumlah Transaksi</p>
            <p class="text-xl sm:text-2xl font-bold text-[#0F3325] mt-1">{{ $totalTransaksi }} ({{ $transaksiLunas }} Lunas)</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5 print-clean">
            <p class="text-xs text-gray-500">Total Buket Terjual</p>
            <p class="text-xl sm:text-2xl font-bold text-[#0F3325] mt-1">{{ number_format($totalItemTerjual) }} pcs</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5 print-clean">
            <p class="text-xs text-gray-500">Rata-rata Nilai Order</p>
            <p class="text-xl sm:text-2xl font-bold text-[#0F3325] mt-1">{{ \App\Support\Format::rupiah($rataNilaiOrder) }}</p>
        </div>
    </div>

    {{-- Breakdown Grids --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-3 print-clean">
            <h3 class="font-serif text-lg font-bold text-[#0F3325]">Produk Terlaris</h3>
            <div class="divide-y divide-[#F0ECE1] text-sm">
                @forelse ($topProduk as $tp)
                    <div class="py-2.5 flex justify-between items-center">
                        <span>{{ $tp->nama_produk_snapshot }} <span class="text-xs text-gray-500">({{ $tp->total_qty }} pcs)</span></span>
                        <span class="font-semibold text-[#0F3325]">{{ \App\Support\Format::rupiah($tp->total_omzet) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-3">Belum ada data produk terjual.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-3 print-clean">
            <h3 class="font-serif text-lg font-bold text-[#0F3325]">Rekap Metode Pembayaran</h3>
            <div class="divide-y divide-[#F0ECE1] text-sm">
                @forelse ($metodeRekap as $metode => $stat)
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="uppercase font-medium text-xs">{{ str_replace('_', ' ', $metode) }} ({{ $stat['jumlah'] }} transaksi)</span>
                        <span class="font-semibold text-[#0F3325]">{{ \App\Support\Format::rupiah($stat['total']) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-3">Belum ada data pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Detailed Transactions Table --}}
    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto print-clean">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Kode</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Pelanggan</th>
                    <th class="py-3 px-4">Item</th>
                    <th class="py-3 px-4">Total</th>
                    <th class="py-3 px-4">Metode / Bayar</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @forelse ($transaksiList as $trx)
                    <tr>
                        <td class="py-3 px-4 font-semibold text-[#0F3325]">{{ $trx->kode_pesanan }}</td>
                        <td class="py-3 px-4 text-xs text-gray-500">{{ \App\Support\Format::tanggal($trx->tanggal_pesanan) }}</td>
                        <td class="py-3 px-4">{{ $trx->pelanggan?->nama_lengkap ?? $trx->nama_penerima }}</td>
                        <td class="py-3 px-4">{{ $trx->detailPesanan->sum('jumlah') }} pcs</td>
                        <td class="py-3 px-4 font-semibold">{{ \App\Support\Format::rupiah($trx->total_harga) }}</td>
                        <td class="py-3 px-4 text-xs">{{ $trx->pembayaran?->labelMetode() }} ({{ $trx->pembayaran?->labelStatus() }})</td>
                        <td class="py-3 px-4 text-xs font-semibold">{{ $trx->labelStatus() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="no-print">
        {{ $transaksiList->links() }}
    </div>
</div>
@endsection
