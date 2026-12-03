@extends('layouts.app')

@section('title', 'Katalog Produk — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#164835]">Katalog Produk</p>
            <h1 class="font-serif text-3xl font-bold text-[#0F3325] mt-1">Semua Koleksi Buket</h1>
            <p class="text-sm text-gray-600 mt-1">Menampilkan {{ $produkList->total() }} pilihan buket terbaik untuk momen spesial Anda.</p>
        </div>

        {{-- Sort Form --}}
        <form action="{{ route('katalog') }}" method="GET" class="flex items-center gap-2">
            @foreach (request()->except(['sort', 'page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <label for="sort" class="text-xs font-semibold text-gray-600">Urutkan:</label>
            <select name="sort" id="sort" onchange="this.form.submit()" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm text-[#162920] focus:outline-none focus:border-[#0F3325]">
                <option value="terlaris" @selected($sort === 'terlaris')>Terlaris</option>
                <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Filter Sidebar --}}
        <aside class="lg:col-span-1 space-y-5">
            <form action="{{ route('katalog') }}" method="GET" class="bg-white rounded-2xl border border-[#ECE8DE] p-5 space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-[#0F3325] text-sm">Filter Pencarian</h2>
                    <a href="{{ route('katalog') }}" class="text-xs text-red-600 hover:underline">Reset</a>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kata Kunci</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: wisuda, silverqueen..." class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Kategori</label>
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="kategori" value="" @checked(!request('kategori')) class="accent-[#0F3325]">
                            <span>Semua Kategori</span>
                        </label>
                        @foreach ($kategoriList as $kat)
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="kategori" value="{{ $kat->slug }}" @checked(request('kategori') === $kat->slug) class="accent-[#0F3325]">
                                <span>{{ $kat->nama_kategori }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Harga Min</label>
                        <input type="number" name="min_harga" value="{{ request('min_harga') }}" placeholder="50000" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-2.5 py-2 text-xs focus:outline-none focus:border-[#0F3325]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Harga Max</label>
                        <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="1500000" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-2.5 py-2 text-xs focus:outline-none focus:border-[#0F3325]">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-[#162920] cursor-pointer">
                        <input type="checkbox" name="promo" value="1" @checked(request()->boolean('promo')) class="accent-[#0F3325] rounded">
                        <span>Hanya Produk Promo / Diskon</span>
                    </label>
                </div>

                <input type="hidden" name="sort" value="{{ $sort }}">
                <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold py-2.5 rounded-xl transition cursor-pointer">
                    Terapkan Filter
                </button>
            </form>
        </aside>

        {{-- Product Grid --}}
        <div class="lg:col-span-3 space-y-6">
            @if ($produkList->isEmpty())
                <div class="bg-white rounded-3xl border border-[#ECE8DE] p-12 text-center space-y-3">
                    <p class="font-serif text-xl font-bold text-[#0F3325]">Produk Tidak Ditemukan</p>
                    <p class="text-sm text-gray-500">Coba ubah kata kunci pencarian atau reset filter kategori Anda.</p>
                    <a href="{{ route('katalog') }}" class="inline-block bg-[#0F3325] text-white text-sm font-semibold px-5 py-2.5 rounded-full">
                        Lihat Semua Buket
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach ($produkList as $produk)
                        <x-product-card :produk="$produk" :wishlist-ids="$wishlistIds" />
                    @endforeach
                </div>

                <div class="pt-2">
                    {{ $produkList->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
