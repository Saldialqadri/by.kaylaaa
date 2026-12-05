@extends('layouts.dashboard')

@section('title', ($produk->exists ? 'Edit' : 'Tambah') . ' Produk — Dashboard')
@section('header', $produk->exists ? 'Edit Produk Buket' : 'Tambah Produk Buket Baru')

@section('content')
<div class="max-w-4xl bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-6">
    <form method="POST" action="{{ $produk->exists ? route('dashboard.produk.update', $produk) : route('dashboard.produk.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if ($produk->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Produk *</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}" placeholder="BK-013" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm uppercase">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori Produk *</label>
                <select name="kategori_id" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_id', $produk->kategori_id) == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Produk *</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Harga Normal (Rp) *</label>
                <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="1000" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Harga Promo (Opsional)</label>
                <input type="number" name="harga_diskon" value="{{ old('harga_diskon', $produk->harga_diskon) }}" min="1000" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Stok *</label>
                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Berat (gram) *</label>
                <input type="number" name="berat_gram" value="{{ old('berat_gram', $produk->berat_gram) }}" min="50" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi Lengkap *</label>
            <textarea name="deskripsi" rows="4" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Spesifikasi &amp; Isi Buket (Opsional)</label>
            <textarea name="spesifikasi" rows="3" placeholder="Isi snack/uang, warna wrap, dimensi ukuran..." class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm">{{ old('spesifikasi', $produk->spesifikasi) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Foto Utama {{ $produk->exists ? '(Opsional jika tidak ganti)' : '*' }}</label>
                <input type="file" name="foto_utama" accept="image/*" {{ $produk->exists ? '' : 'required' }} class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E8EFEA] file:text-[#0F3325] file:font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Foto Tambahan Galeri (Bisa pilih banyak)</label>
                <input type="file" name="foto_tambahan[]" accept="image/*" multiple class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E8EFEA] file:text-[#0F3325] file:font-semibold">
            </div>
        </div>

        @if ($produk->exists && $produk->fotoProduk->isNotEmpty())
            <div>
                <p class="text-xs font-semibold text-gray-600 mb-2">Foto Saat Ini</p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($produk->fotoProduk as $foto)
                        <div class="relative w-20 h-20 rounded-xl bg-[#F5F3EE] p-1 border {{ $foto->is_utama ? 'border-[#0F3325]' : 'border-[#E2DDD0]' }}">
                            <img src="{{ \App\Support\Format::imageUrl($foto->path_foto) }}" alt="" class="w-full h-full object-contain">
                            @if ($foto->is_utama)
                                <span class="absolute -top-2 -right-2 bg-[#0F3325] text-white text-[9px] px-1.5 py-0.5 rounded-full">Utama</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex flex-wrap gap-6 pt-1">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $produk->is_featured)) class="accent-[#0F3325]">
                <span>Tampilkan di Pilihan Terbaik Beranda</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $produk->exists ? $produk->is_active : true)) class="accent-[#0F3325]">
                <span>Produk Aktif Dijual</span>
            </label>
        </div>

        <div class="flex items-center gap-3 pt-3">
            <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-6 py-2.5 rounded-full cursor-pointer">
                Simpan Produk
            </button>
            <a href="{{ route('dashboard.produk.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
