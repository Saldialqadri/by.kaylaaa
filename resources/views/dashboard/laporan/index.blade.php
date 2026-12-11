@extends('layouts.dashboard')

@section('title', 'Rekap Data Penjualan')
@section('header', 'Rekap Data Penjualan')

@section('content')
<style>
@media print {
    @page { size: A4 landscape; margin: 12mm; }
    html, body { display: block !important; height: auto !important; overflow: visible !important; background: #ffffff !important; color: #111827 !important; }
    .no-print { display: none !important; }
    main { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .print-clean {
        background: #ffffff !important;
        box-shadow: none !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 8px !important;
        overflow: visible !important;
    }
    .overflow-x-auto { overflow: visible !important; }
    table { width: 100% !important; border-collapse: collapse !important; font-size: 12px !important; }
    th, td { padding: 8px 10px !important; border-bottom: 1px solid #E5E7EB !important; }
    tr { page-break-inside: avoid !important; }
}
</style>
<div class="space-y-6">
    {{-- Filter & Export Actions --}}
    <div class="no-print bg-white rounded-3xl shadow-sm p-5 flex flex-wrap items-end justify-between gap-4">
        <form action="{{ route('dashboard.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Pembukuan Bulan</label>
                <input type="month" name="bulan" value="{{ request('bulan') }}" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Status Pesanan</label>
                <select name="status_pesanan" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pesanan::statusLabels() as $k => $lbl)
                        <option value="{{ $k }}" @selected(request('status_pesanan') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Status Bayar</label>
                <select name="status_pembayaran" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pembayaran::statusLabels() as $k => $lbl)
                        <option value="{{ $k }}" @selected(request('status_pembayaran') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-sm font-semibold px-5 py-2 rounded-full cursor-pointer transition">Tampilkan</button>
            @if (request()->hasAny(['bulan', 'dari', 'sampai', 'status_pesanan', 'status_pembayaran']))
                <a href="{{ route('dashboard.laporan.index') }}" class="bg-[#F3F2FA] hover:bg-[#E4E2F3] text-[#4343B8] text-sm font-semibold px-4 py-2 rounded-full transition">Reset</a>
            @endif
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard.laporan.export', request()->query()) }}" class="bg-[#ECEBF5] hover:bg-[#DFDDF0] text-[#4343B8] text-xs font-semibold px-4 py-2.5 rounded-full transition">
                Ekspor CSV / Excel
            </a>
            <button type="button" onclick="window.print()" class="bg-[#F44D85] hover:bg-[#E03B73] text-white text-xs font-semibold px-4 py-2.5 rounded-full transition cursor-pointer">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Print Header --}}
    <div class="hidden print:flex items-end justify-between border-b-2 border-gray-900 pb-3 mb-4">
        <div>
            <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold">Laporan Resmi Penjualan</p>
            <h2 class="text-xl font-bold text-gray-900">by.kaylaaa E.Craft</h2>
        </div>
        <div class="text-right text-[11px] text-gray-600">
            @if (request('bulan'))
                <p>Periode: <strong>{{ request('bulan') }}</strong></p>
            @elseif (request('dari') || request('sampai'))
                <p>Periode: <strong>{{ request('dari') ?? '-' }} s/d {{ request('sampai') ?? '-' }}</strong></p>
            @else
                <p>Periode: <strong>Semua Waktu</strong></p>
            @endif
            <p>Dicetak: {{ now()->timezone('Asia/Makassar')->format('d M Y, H:i') }} WITA</p>
        </div>
    </div>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 shadow-sm print-clean">
            <p class="text-xs text-gray-500">Total Omzet Lunas</p>
            <p class="text-xl sm:text-2xl font-extrabold text-[#1F2033] mt-1">{{ \App\Support\Format::rupiah($totalOmzetLunas) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow-sm print-clean">
            <p class="text-xs text-gray-500">Jumlah Transaksi</p>
            <p class="text-xl sm:text-2xl font-extrabold text-[#1F2033] mt-1">{{ $totalTransaksi }} ({{ $transaksiLunas }} Lunas)</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow-sm print-clean">
            <p class="text-xs text-gray-500">Total Buket Terjual</p>
            <p class="text-xl sm:text-2xl font-extrabold text-[#1F2033] mt-1">{{ number_format($totalItemTerjual) }} pcs</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow-sm print-clean">
            <p class="text-xs text-gray-500">Rata-rata Nilai Order</p>
            <p class="text-xl sm:text-2xl font-extrabold text-[#1F2033] mt-1">{{ \App\Support\Format::rupiah($rataNilaiOrder) }}</p>
        </div>
    </div>

    {{-- Breakdown Grids --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm space-y-3 print-clean">
            <h3 class="text-base font-bold text-[#1F2033]">Produk Terlaris</h3>
            <div class="divide-y divide-[#F5F4FA] text-sm">
                @forelse ($topProduk as $tp)
                    <div class="py-2.5 flex justify-between items-center gap-2">
                        <span>{{ $tp->nama_produk_snapshot }} <span class="text-xs text-gray-500">({{ $tp->total_qty }} pcs)</span></span>
                        <span class="font-bold text-[#5B5BD6] whitespace-nowrap">{{ \App\Support\Format::rupiah($tp->total_omzet) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-3">Belum ada data produk terjual.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm space-y-3 print-clean print:break-before-page">
            <h3 class="text-base font-bold text-[#1F2033]">Rekap Metode Pembayaran</h3>
            <div class="divide-y divide-[#F5F4FA] text-sm">
                @php
                    $rekapTotalTrx = 0;
                    $rekapTotalNominal = 0;
                @endphp
                @forelse ($metodeRekap as $metode => $stat)
                    @php
                        $rekapTotalTrx += $stat['jumlah'];
                        $rekapTotalNominal += $stat['total'];
                    @endphp
                    <div class="py-2.5 grid grid-cols-3 items-center gap-2">
                        <span class="uppercase font-semibold text-xs text-gray-700">{{ str_replace('_', ' ', $metode) }}</span>
                        <span class="text-xs text-gray-500 text-center">{{ $stat['jumlah'] }} transaksi</span>
                        <span class="font-bold text-[#5B5BD6] text-right whitespace-nowrap">{{ \App\Support\Format::rupiah($stat['total']) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-3">Belum ada data pembayaran.</p>
                @endforelse
                @if ($metodeRekap->isNotEmpty())
                    <div class="pt-3 mt-1 border-t-2 border-[#EFEFF6] grid grid-cols-3 items-center gap-2">
                        <span class="font-bold text-xs uppercase text-[#1F2033]">Total</span>
                        <span class="font-bold text-xs text-[#1F2033] text-center">{{ $rekapTotalTrx }} transaksi</span>
                        <span class="font-extrabold text-[#1F2033] text-right whitespace-nowrap">{{ \App\Support\Format::rupiah($rekapTotalNominal) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Detailed Transactions Table --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden print-clean">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white no-print">
            <h3 class="text-sm sm:text-base font-bold">Rincian Transaksi</h3>
            <span class="text-xs text-white/80">{{ $transaksiList->total() }} transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Item</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Metode / Bayar</th>
                        <th class="py-3.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @forelse ($transaksiList as $trx)
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4 font-bold text-[#1F2033] whitespace-nowrap">{{ $trx->kode_pesanan }}</td>
                            <td class="py-3.5 px-4 text-xs text-gray-500 whitespace-nowrap">{{ \App\Support\Format::tanggal($trx->tanggal_pesanan) }}</td>
                            <td class="py-3.5 px-4">{{ $trx->pelanggan?->nama_lengkap ?? $trx->nama_penerima }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{{ $trx->detailPesanan->sum('jumlah') }} pcs</td>
                            <td class="py-3.5 px-4 font-bold text-[#1F2033] whitespace-nowrap">{{ \App\Support\Format::rupiah($trx->total_harga) }}</td>
                            <td class="py-3.5 px-4 text-xs whitespace-nowrap">{{ $trx->pembayaran?->labelMetode() }} ({{ $trx->pembayaran?->labelStatus() }})</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @php
                                    $statusBadge = match ($trx->status_pesanan) {
                                        'dibatalkan' => 'bg-red-100 text-red-700 font-bold',
                                        'selesai' => 'bg-emerald-100 text-emerald-800 font-semibold',
                                        'dikirim' => 'bg-blue-100 text-blue-800 font-semibold',
                                        'diproses' => 'bg-[#ECEBF5] text-[#4343B8] font-semibold',
                                        default => 'bg-amber-100 text-amber-800 font-semibold',
                                    };
                                @endphp
                                <span class="inline-block whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs {{ $statusBadge }}">{{ $trx->labelStatus() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
                @if ($transaksiList->isNotEmpty())
                    <tfoot>
                        <tr class="border-t-2 border-[#EFEFF6] bg-[#FAF9FD] font-bold text-[#1F2033]">
                            <td colspan="3" class="py-3.5 px-4 text-xs uppercase tracking-wider">Total</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{{ $transaksiList->sum(fn ($t) => $t->detailPesanan->sum('jumlah')) }} pcs</td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-[#5B5BD6]">{{ \App\Support\Format::rupiah($transaksiList->sum('total_harga')) }}</td>
                            <td colspan="2" class="py-3.5 px-4"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <div class="no-print bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $transaksiList->links() }}
    </div>
</div>
@endsection
