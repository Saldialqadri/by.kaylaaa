@extends('layouts.dashboard')

@section('title', 'Kelola Kategori Produk')
@section('header', 'Kelola Kategori Produk')

@section('content')
<div class="space-y-5">
    <div class="bg-white/25 backdrop-blur-md border border-white/30 rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('dashboard.kategori.index') }}" method="GET" class="flex flex-wrap gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kategori..." class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] placeholder-gray-400 focus:outline-none min-w-[200px] flex-1 max-w-xs">
            <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-sm font-semibold px-5 py-2 rounded-full shadow-sm transition cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('dashboard.kategori.create') }}" class="bg-[#F44D85] hover:bg-[#E03B73] text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm transition whitespace-nowrap">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white">
            <h2 class="text-sm sm:text-base font-bold">Daftar Kategori Produk</h2>
            <span class="text-xs text-white/80">{{ $kategoriList->total() }} kategori</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Slug</th>
                        <th class="py-3.5 px-4">Jumlah Produk</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @forelse ($kategoriList as $kat)
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4 font-bold text-[#5B5BD6] whitespace-nowrap">{{ $kat->urutan }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background-color: {{ $kat->warna_badge }}">
                                        <x-kategori-icon :ikon="$kat->ikon" class="w-4 h-4 text-[#1F2033]" />
                                    </span>
                                    <span class="font-bold text-[#1F2033] whitespace-nowrap">{{ $kat->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-500 whitespace-nowrap">{{ $kat->slug }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-gray-600">{{ $kat->produk_count }} produk</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block whitespace-nowrap px-3 py-0.5 rounded-full text-xs font-semibold {{ $kat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $kat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('dashboard.kategori.edit', $kat) }}" class="px-3.5 py-1.5 rounded-full bg-[#ECEBF5] hover:bg-[#DFDDF0] text-[#4343B8] text-xs font-semibold transition">Edit</a>
                                    <form method="POST" action="{{ route('dashboard.kategori.destroy', $kat) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-gray-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $kategoriList->links() }}
    </div>
</div>
@endsection
