@extends('layouts.dashboard')

@section('title', 'Kelola Produk — Dashboard')
@section('header', 'Kelola Katalog Produk')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('dashboard.produk.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama produk..." class="bg-white border border-[#E2DDD0] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
            <select name="kategori_id" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
            <select name="status" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-4 py-2 rounded-xl cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('dashboard.produk.create') }}" class="bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-5 py-2.5 rounded-full">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4">Terjual</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @forelse ($produkList as $p)
                    <tr>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $p->fotoUtamaUrl() }}" alt="" class="w-12 h-12 rounded-xl bg-[#F5F3EE] object-contain p-1 shrink-0">
                                <div>
                                    <p class="font-semibold text-[#0F3325]">{{ $p->nama_produk }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->kode_produk }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-xs">{{ $p->kategori?->nama_kategori }}</td>
                        <td class="py-3 px-4">
                            <p class="font-semibold text-[#0F3325]">{{ \App\Support\Format::rupiah($p->hargaEfektif()) }}</p>
                            @if ($p->persen_diskon > 0)
                                <p class="text-xs text-gray-400 line-through">{{ \App\Support\Format::rupiah($p->harga) }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold {{ $p->stok <= 5 ? 'text-red-600' : 'text-[#162920]' }}">{{ $p->stok }}</span>
                        </td>
                        <td class="py-3 px-4">{{ $p->jumlah_terjual }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('dashboard.produk.edit', $p) }}" class="px-3 py-1.5 rounded-full bg-[#E8EFEA] hover:bg-[#D5E4DA] text-[#0F3325] text-xs font-semibold transition">Edit</a>
                                <form method="POST" action="{{ route('dashboard.produk.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-gray-500">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $produkList->links() }}
</div>
@endsection
