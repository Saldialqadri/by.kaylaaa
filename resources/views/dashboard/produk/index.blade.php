@extends('layouts.dashboard')

@section('title', 'Kelola Katalog Produk')
@section('header', 'Kelola Katalog Produk')

@section('content')
<div class="space-y-5">
    <div class="bg-white/25 backdrop-blur-md border border-white/30 rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('dashboard.produk.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama produk..." class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] placeholder-gray-400 focus:outline-none min-w-[200px] flex-1 max-w-xs">
            <select name="kategori_id" class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033]">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
            <select name="status" class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033]">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-sm font-semibold px-5 py-2 rounded-full shadow-sm transition cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('dashboard.produk.create') }}" class="bg-[#F44D85] hover:bg-[#E03B73] text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm transition whitespace-nowrap">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white">
            <h2 class="text-sm sm:text-base font-bold">Daftar Produk</h2>
            <span class="text-xs text-white/80">{{ $produkList->total() }} produk</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Harga</th>
                        <th class="py-3.5 px-4">Stok</th>
                        <th class="py-3.5 px-4">Terjual</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @forelse ($produkList as $p)
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->fotoUtamaUrl() }}" alt="" class="w-12 h-12 rounded-2xl bg-[#FAF9FD] border border-[#EFEFF6] object-contain p-1 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#1F2033]">{{ $p->nama_produk }}</p>
                                        <p class="text-xs text-gray-500">{{ $p->kode_produk }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-gray-600 whitespace-nowrap">{{ $p->kategori?->nama_kategori }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-bold text-[#1F2033]">{{ \App\Support\Format::rupiah($p->hargaEfektif()) }}</p>
                                @if ($p->persen_diskon > 0)
                                    <p class="text-xs text-gray-400 line-through">{{ \App\Support\Format::rupiah($p->harga) }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="font-bold {{ $p->stok <= 5 ? 'text-[#F44D85]' : 'text-[#1F2033]' }}">{{ $p->stok }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-gray-600">{{ $p->jumlah_terjual }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block whitespace-nowrap px-3 py-0.5 rounded-full text-xs font-semibold {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('dashboard.produk.edit', $p) }}" class="px-3.5 py-1.5 rounded-full bg-[#ECEBF5] hover:bg-[#DFDDF0] text-[#4343B8] text-xs font-semibold transition">Edit</a>
                                    <form method="POST" action="{{ route('dashboard.produk.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-gray-500">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $produkList->links() }}
    </div>
</div>
@endsection
