@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan & Pembayaran')
@section('header', 'Kelola Pesanan & Pembayaran')

@section('content')
<div class="space-y-5">
    <div class="bg-white/25 backdrop-blur-md border border-white/30 rounded-3xl p-4 sm:p-5">
        <form action="{{ route('dashboard.pesanan.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan atau penerima..." class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5B5BD6]/30 flex-1 min-w-[200px]">
            <select name="status_pesanan" class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] focus:outline-none">
                <option value="">Semua Status Pesanan</option>
                @foreach (\App\Models\Pesanan::statusLabels() as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('status_pesanan') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <select name="status_pembayaran" class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] focus:outline-none">
                <option value="">Semua Status Bayar</option>
                @foreach (\App\Models\Pembayaran::statusLabels() as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('status_pembayaran') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-sm font-semibold px-5 py-2 rounded-full shadow-sm transition cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white">
            <h2 class="text-sm sm:text-base font-bold">Daftar Pesanan Masuk</h2>
            <span class="text-xs text-white/80">{{ $pesananList->total() }} pesanan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Kode Pesanan</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Metode</th>
                        <th class="py-3.5 px-4">Status Bayar</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @forelse ($pesananList as $ord)
                        @php
                            $metodeShort = match ($ord->pembayaran?->metode_pembayaran) {
                                'cod' => 'COD',
                                'qris' => 'QRIS',
                                'transfer_bank' => 'Transfer Bank',
                                default => $ord->pembayaran?->labelMetode() ?? '-',
                            };
                        @endphp
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4 font-bold text-[#1F2033] whitespace-nowrap">{{ $ord->kode_pesanan }}</td>
                            <td class="py-3.5 px-4 text-xs text-gray-500 whitespace-nowrap">{{ \App\Support\Format::tanggal($ord->tanggal_pesanan) }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-semibold text-[#1F2033]">{{ $ord->nama_penerima }}</p>
                                <p class="text-xs text-gray-500">{{ $ord->kota_pengiriman }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-[#1F2033] whitespace-nowrap">{{ \App\Support\Format::rupiah($ord->total_harga) }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($ord->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                                    <span class="text-xs text-gray-400">-</span>
                                @else
                                    <span class="inline-block whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-bold bg-[#F3F2FA] text-[#5B5BD6]">
                                        {{ $metodeShort }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($ord->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                                    <span class="text-xs text-gray-400">-</span>
                                @else
                                    <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold {{ $ord->pembayaran?->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-800' : ($ord->pembayaran?->status_pembayaran === 'menunggu_verifikasi' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $ord->pembayaran?->labelStatus() ?? '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($ord->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                                    <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold bg-[#ECEBF5] text-[#4343B8]">
                                        {{ $ord->labelStatus() }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('dashboard.pesanan.show', $ord) }}" class="px-3.5 py-1.5 rounded-full bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-xs font-semibold transition">Kelola</a>
                                    <a href="{{ route('dashboard.pesanan.invoice', $ord) }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-[#F3F2FA] hover:bg-[#E4E2F3] text-[#4343B8] text-xs font-semibold transition">Invoice</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-gray-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $pesananList->links() }}
    </div>
</div>
@endsection
