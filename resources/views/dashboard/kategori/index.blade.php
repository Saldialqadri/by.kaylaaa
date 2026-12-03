@extends('layouts.dashboard')

@section('title', 'Kategori Produk — Dashboard')
@section('header', 'Kelola Kategori Produk')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('dashboard.kategori.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kategori..." class="bg-white border border-[#E2DDD0] rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
            <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-4 py-2 rounded-xl cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('dashboard.kategori.create') }}" class="bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-5 py-2.5 rounded-full">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Urutan</th>
                    <th class="py-3 px-4">Nama Kategori</th>
                    <th class="py-3 px-4">Slug</th>
                    <th class="py-3 px-4">Jumlah Produk</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @forelse ($kategoriList as $kat)
                    <tr>
                        <td class="py-3 px-4 font-semibold">{{ $kat->urutan }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: {{ $kat->warna_badge }}">
                                    <x-kategori-icon :ikon="$kat->ikon" class="w-4 h-4 text-[#0F3325]" />
                                </span>
                                <span class="font-semibold text-[#0F3325]">{{ $kat->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-xs text-gray-500">{{ $kat->slug }}</td>
                        <td class="py-3 px-4">{{ $kat->produk_count }} produk</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $kat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $kat->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('dashboard.kategori.edit', $kat) }}" class="px-3 py-1.5 rounded-full bg-[#E8EFEA] hover:bg-[#D5E4DA] text-[#0F3325] text-xs font-semibold transition">Edit</a>
                                <form method="POST" action="{{ route('dashboard.kategori.destroy', $kat) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $kategoriList->links() }}
</div>
@endsection
