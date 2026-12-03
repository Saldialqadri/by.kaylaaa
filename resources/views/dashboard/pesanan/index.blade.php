@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan & Pembayaran — Dashboard')
@section('header', 'Pesanan & Verifikasi Pembayaran')

@section('content')
<div class="space-y-5">
    <form action="{{ route('dashboard.pesanan.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan atau penerima..." class="bg-white border border-[#E2DDD0] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
        <select name="status_pesanan" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            <option value="">Semua Status Pesanan</option>
            @foreach (\App\Models\Pesanan::statusLabels() as $k => $lbl)
                <option value="{{ $k }}" @selected(request('status_pesanan') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="status_pembayaran" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            <option value="">Semua Status Bayar</option>
            @foreach (\App\Models\Pembayaran::statusLabels() as $k => $lbl)
                <option value="{{ $k }}" @selected(request('status_pembayaran') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-4 py-2 rounded-xl cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Kode Pesanan</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Pelanggan / Penerima</th>
                    <th class="py-3 px-4">Total</th>
                    <th class="py-3 px-4">Pembayaran</th>
                    <th class="py-3 px-4">Status Pesanan</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @forelse ($pesananList as $ord)
                    <tr>
                        <td class="py-3 px-4 font-bold text-[#0F3325]">{{ $ord->kode_pesanan }}</td>
                        <td class="py-3 px-4 text-xs text-gray-500">{{ \App\Support\Format::tanggal($ord->tanggal_pesanan) }}</td>
                        <td class="py-3 px-4">
                            <p class="font-medium">{{ $ord->nama_penerima }}</p>
                            <p class="text-xs text-gray-500">{{ $ord->kota_pengiriman }}</p>
                        </td>
                        <td class="py-3 px-4 font-semibold">{{ \App\Support\Format::rupiah($ord->total_harga) }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ord->pembayaran?->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-800' : ($ord->pembayaran?->status_pembayaran === 'menunggu_verifikasi' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $ord->pembayaran?->labelStatus() ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8EFEA] text-[#0F3325]">
                                {{ $ord->labelStatus() }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('dashboard.pesanan.show', $ord) }}" class="px-3 py-1.5 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition">Kelola</a>
                                <a href="{{ route('dashboard.pesanan.invoice', $ord) }}" target="_blank" class="px-3 py-1.5 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition">Invoice</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-gray-500">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $pesananList->links() }}
</div>
@endsection
