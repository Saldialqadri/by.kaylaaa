@extends('layouts.dashboard')

@section('title', 'Moderasi Ulasan — Admin')
@section('header', 'Moderasi Ulasan Pelanggan')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Pelanggan</th>
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Rating &amp; Komentar</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @forelse ($ulasanList as $ul)
                    <tr>
                        <td class="py-3 px-4 text-xs font-semibold">{{ $ul->pelanggan?->nama_lengkap }}</td>
                        <td class="py-3 px-4 text-xs">{{ $ul->produk?->nama_produk }}</td>
                        <td class="py-3 px-4">
                            <p class="text-xs font-bold text-amber-500">★ {{ $ul->rating }}/5</p>
                            <p class="text-xs text-gray-600 max-w-md">{{ $ul->komentar }}</p>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ul->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $ul->is_approved ? 'Ditampilkan' : 'Disembunyikan' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <form method="POST" action="{{ route('dashboard.ulasan.toggle', $ul) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-full bg-[#E8EFEA] hover:bg-[#D5E4DA] text-[#0F3325] text-xs font-semibold transition cursor-pointer">
                                        {{ $ul->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('dashboard.ulasan.destroy', $ul) }}" class="inline" onsubmit="return confirm('Hapus ulasan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-500">Belum ada ulasan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $ulasanList->links() }}
</div>
@endsection
