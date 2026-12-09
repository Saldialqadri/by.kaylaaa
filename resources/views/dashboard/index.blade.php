@extends('layouts.dashboard')

@section('title', 'Ringkasan Dashboard — by.kaylaaa E.Craft')
@section('header', 'Dashboard ' . ucfirst(auth()->user()->role?->nama_role ?? 'Pengelola'))

@section('content')
<div class="space-y-6">
    {{-- Top Bento Row (Activity Chart + Frosted Orders + Highlight Card) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-12 gap-5 items-stretch">
        {{-- Card 1: Pendapatan & Aktivitas Pesanan (White Card with Pink Pill Bars) --}}
        <div class="xl:col-span-4 bg-white rounded-3xl p-6 shadow-sm flex flex-col justify-between space-y-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#1F2033]">Aktivitas &amp; Pendapatan</h2>
                    <p class="text-2xl font-extrabold text-[#1F2033] mt-1">{{ \App\Support\Format::rupiah($totalPendapatan) }}</p>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold shrink-0">
                    &#8599; Lunas
                </span>
            </div>

            {{-- Vertical Pill Bar Chart for Order Statuses --}}
            <div class="grid grid-cols-5 gap-2 items-end h-28 pt-2">
                @foreach (\App\Models\Pesanan::statusLabels() as $key => $label)
                    @php
                        $count = $statusBreakdown[$key] ?? 0;
                        $pct = $totalPesanan > 0 ? max(18, round(($count / $totalPesanan) * 100)) : 18;
                        $barColor = match ($key) {
                            'selesai' => 'bg-[#F44D85]',
                            'diproses' => 'bg-[#7C7CE0]',
                            'dikirim' => 'bg-[#F99DC0]',
                            'menunggu_pembayaran' => 'bg-[#FBBF24]',
                            default => 'bg-[#CBD5E1]',
                        };
                        $shortLabel = match ($key) {
                            'menunggu_pembayaran' => 'Bayar',
                            'diproses' => 'Proses',
                            'dikirim' => 'Kirim',
                            'selesai' => 'Selesai',
                            default => 'Batal',
                        };
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full gap-1.5" title="{{ $label }}: {{ $count }} pesanan">
                        <span class="text-[10px] font-bold text-gray-500">{{ $count }}</span>
                        <div class="w-3.5 sm:w-4 bg-[#F3F2FA] rounded-full h-16 flex items-end overflow-hidden p-0.5">
                            <div class="w-full rounded-full {{ $barColor }}" style="height: {{ $pct }}%"></div>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-500 truncate">{{ $shortLabel }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Card 2: Pesanan Terbaru (Frosted Glass Card matching reference "Project team") --}}
        <div class="xl:col-span-5 bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-6 text-white flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Pesanan Terbaru</h2>
                <a href="{{ route('dashboard.pesanan.index') }}" class="text-xs font-semibold text-white/85 hover:text-white transition">Lihat Semua &rarr;</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($pesananTerbaru->take(3) as $ord)
                    @php
                        $pillClass = match ($ord->status_pesanan) {
                            'selesai' => 'bg-[#B8E6D4] text-[#14533C]',
                            'diproses' => 'bg-[#DCD8F8] text-[#3730A3]',
                            'dikirim' => 'bg-[#FDE68A] text-[#78350F]',
                            'dibatalkan' => 'bg-[#FECACA] text-[#7F1D1D]',
                            default => 'bg-[#FBCFE8] text-[#831843]',
                        };
                    @endphp
                    <a href="{{ route('dashboard.pesanan.show', $ord) }}" class="flex items-center justify-between gap-3 p-2.5 rounded-2xl bg-white/10 hover:bg-white/20 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-full bg-white text-[#5B5BD6] flex items-center justify-center text-xs font-extrabold uppercase shrink-0">
                                {{ substr($ord->pelanggan?->nama_lengkap ?? 'P', 0, 1) }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-white truncate">{{ $ord->pelanggan?->nama_lengkap ?? '-' }}</p>
                                <p class="text-[11px] text-white/75 truncate">{{ $ord->kode_pesanan }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap {{ $pillClass }}">
                            {{ $ord->labelStatus() }}
                        </span>
                        <span class="text-xs font-semibold text-white whitespace-nowrap hidden sm:inline">
                            {{ \App\Support\Format::rupiah($ord->total_harga) }} &rsaquo;
                        </span>
                    </a>
                @empty
                    <p class="text-xs text-white/80 py-4 text-center">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </div>

        {{-- Card 3: Ringkasan Toko & Verifikasi (White Highlight Card) --}}
        <div class="md:col-span-2 xl:col-span-3 bg-white rounded-3xl p-6 shadow-sm flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#1F2033]">Status Toko</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Ringkasan operasional</p>
                </div>
                <span class="w-8 h-8 rounded-full bg-[#F3F2FA] text-[#5B5BD6] flex items-center justify-center text-xs font-bold">
                    &#9733;
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-2xl bg-[#FAF9FD]">
                    <span class="text-gray-600 font-medium">Perlu Verifikasi</span>
                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ $pesananPerluVerifikasi > 0 ? 'bg-[#F44D85]/15 text-[#D81B60]' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $pesananPerluVerifikasi }} Pesanan
                    </span>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-2xl bg-[#FAF9FD]">
                    <span class="text-gray-600 font-medium">Total Pesanan</span>
                    <span class="font-bold text-[#1F2033]">{{ number_format($totalPesanan) }}</span>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-2xl bg-[#FAF9FD]">
                    <span class="text-gray-600 font-medium">Produk Aktif</span>
                    <span class="font-bold text-[#1F2033]">{{ number_format($totalProdukAktif) }}</span>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-2xl bg-[#FAF9FD]">
                    <span class="text-gray-600 font-medium">Pelanggan &amp; Rating</span>
                    <span class="font-bold text-[#1F2033]">{{ number_format($totalPelanggan) }} (&starf; {{ number_format($rataRating, 1) }})</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Integrated Panel (matching reference schedule/table container) --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        {{-- Lavender Panel Header --}}
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 text-white">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-base sm:text-lg font-bold">Daftar Pesanan &amp; Stok</h2>
                <span class="text-xs text-white/80">{{ $totalPesanan }} total pesanan tercatat</span>
            </div>
            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('dashboard.pesanan.index') }}" class="flex items-center gap-2 bg-white/20 rounded-full px-3.5 py-1.5">
                    <svg class="w-3.5 h-3.5 text-white/80 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="q" placeholder="Cari pesanan..." class="bg-transparent text-xs text-white placeholder-white/75 focus:outline-none w-32 sm:w-44">
                </form>
                <a href="{{ route('dashboard.laporan.index') }}" class="px-3.5 py-1.5 rounded-full bg-white text-[#5B5BD6] text-xs font-bold hover:bg-white/90 transition whitespace-nowrap">
                    Laporan
                </a>
            </div>
        </div>

        {{-- Panel Body: Left Categories/Stock + Right Orders Table --}}
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Left Column: Categories & Low Stock --}}
            <div class="lg:col-span-4 bg-[#FAF9FD] border-b lg:border-b-0 lg:border-r border-[#EFEFF6] p-6 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Produk per Kategori</h3>
                    <div class="space-y-3">
                        @foreach ($kategoriStats as $kat)
                            @php
                                $maxProduk = max(1, (int) $kategoriStats->max('produk_count'));
                                $pct = round(($kat->produk_count / $maxProduk) * 100);
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1">
                                    <span class="text-[#1F2033]">{{ $kat->nama_kategori }}</span>
                                    <span class="text-[#5B5BD6]">{{ $kat->produk_count }}</span>
                                </div>
                                <div class="w-full h-2 bg-[#ECEBF5] rounded-full overflow-hidden">
                                    <div class="h-full bg-[#7C7CE0] rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3 border-t border-[#EFEFF6] pt-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Stok Menipis (&le; 10)</h3>
                        <a href="{{ route('dashboard.produk.index') }}" class="text-xs font-semibold text-[#5B5BD6] hover:underline">Kelola</a>
                    </div>
                    <div class="space-y-2">
                        @forelse ($produkStokRendah ?? [] as $prod)
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="text-[#1F2033] font-medium truncate">{{ $prod->nama_produk }}</span>
                                <span class="px-2 py-0.5 rounded-full font-bold shrink-0 {{ $prod->stok <= 3 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $prod->stok }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500">Semua stok aman.</p>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('dashboard.produk.create') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#5B5BD6] hover:text-[#4343B8] pt-2">
                    <span class="w-6 h-6 rounded-full bg-[#5B5BD6] text-white flex items-center justify-center text-sm">+</span>
                    <span>Tambah Produk Baru</span>
                </a>
            </div>

            {{-- Right Column: Recent Orders Table --}}
            <div class="lg:col-span-8 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-[#1F2033]">Pesanan Masuk</h3>
                    <a href="{{ route('dashboard.pesanan.index') }}" class="text-xs font-semibold text-[#5B5BD6] hover:underline">Semua Pesanan &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-[#EFEFF6] text-[11px] uppercase text-gray-400">
                                <th class="py-2.5 pr-3">Kode</th>
                                <th class="py-2.5 pr-3">Pelanggan</th>
                                <th class="py-2.5 pr-3">Pembayaran</th>
                                <th class="py-2.5 pr-3">Total</th>
                                <th class="py-2.5 pr-3">Status</th>
                                <th class="py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5F4FA]">
                            @forelse ($pesananTerbaru as $ord)
                                <tr class="align-middle hover:bg-[#FAF9FD] transition">
                                    <td class="py-3 pr-3 font-bold text-[#1F2033] whitespace-nowrap">{{ $ord->kode_pesanan }}</td>
                                    <td class="py-3 pr-3 text-gray-700 whitespace-nowrap">{{ $ord->pelanggan?->nama_lengkap ?? '-' }}</td>
                                    <td class="py-3 pr-3 text-xs text-gray-500 whitespace-nowrap">{{ $ord->pembayaran?->labelMetode() ?? '-' }}</td>
                                    <td class="py-3 pr-3 font-semibold text-[#1F2033] whitespace-nowrap">{{ \App\Support\Format::rupiah($ord->total_harga) }}</td>
                                    <td class="py-3 pr-3 whitespace-nowrap">
                                        <span class="inline-block whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#ECEBF5] text-[#4343B8]">
                                            {{ $ord->labelStatus() }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('dashboard.pesanan.show', $ord) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-xs font-semibold transition">Kelola</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-gray-500 text-xs">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
