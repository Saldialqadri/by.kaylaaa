@extends('layouts.dashboard')

@section('title', 'Moderasi Ulasan — Admin')
@section('header', 'Moderasi Ulasan Pelanggan')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white">
            <h2 class="text-sm sm:text-base font-bold">Daftar Ulasan Pelanggan</h2>
            <span class="text-xs text-white/80">{{ $ulasanList->total() }} ulasan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Rating &amp; Komentar</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @forelse ($ulasanList as $ul)
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4 text-xs font-bold text-[#1F2033] whitespace-nowrap">{{ $ul->pelanggan?->nama_lengkap }}</td>
                            <td class="py-3.5 px-4 text-xs text-gray-700">{{ $ul->produk?->nama_produk }}</td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-bold text-amber-500">&#9733; {{ $ul->rating }}/5</p>
                                <p class="text-xs text-gray-600 max-w-md">{{ $ul->komentar }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block whitespace-nowrap px-3 py-0.5 rounded-full text-xs font-semibold {{ $ul->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $ul->is_approved ? 'Ditampilkan' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('dashboard.ulasan.toggle', $ul) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full bg-[#ECEBF5] hover:bg-[#DFDDF0] text-[#4343B8] text-xs font-semibold transition cursor-pointer">
                                            {{ $ul->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('dashboard.ulasan.destroy', $ul) }}" class="inline" onsubmit="return confirm('Hapus ulasan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-gray-500">Belum ada ulasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $ulasanList->links() }}
    </div>
</div>
@endsection
