@extends('layouts.dashboard')

@section('title', ($kategori->exists ? 'Edit' : 'Tambah') . ' Kategori — Dashboard')
@section('header', $kategori->exists ? 'Edit Kategori Produk' : 'Tambah Kategori Produk')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-5">
    <form method="POST" action="{{ $kategori->exists ? route('dashboard.kategori.update', $kategori) : route('dashboard.kategori.store') }}" class="space-y-4">
        @csrf
        @if ($kategori->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kategori *</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Ikon *</label>
                <select name="ikon" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
                    @foreach (['banknote' => 'Uang', 'candy' => 'Cokelat', 'graduation' => 'Wisuda', 'heart' => 'Pernikahan', 'cake' => 'Ulang Tahun', 'flower' => 'Bunga', 'gift' => 'Snack/Hadiah', 'basket' => 'Keranjang'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('ikon', $kategori->ikon ?? 'gift') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Warna Badge Hex *</label>
                <input type="text" name="warna_badge" value="{{ old('warna_badge', $kategori->warna_badge ?? '#E8EFEA') }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Urutan Tampil *</label>
                <input type="number" name="urutan" value="{{ old('urutan', $kategori->urutan ?? 1) }}" min="0" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $kategori->exists ? $kategori->is_active : true)) class="accent-[#0F3325]">
            <span>Aktifkan kategori ini di etalase</span>
        </label>

        <div class="flex items-center gap-3 pt-3">
            <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-6 py-2.5 rounded-full cursor-pointer">
                Simpan Kategori
            </button>
            <a href="{{ route('dashboard.kategori.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
