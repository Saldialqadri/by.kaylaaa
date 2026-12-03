@extends('layouts.app')

@section('title', 'Wishlist Saya — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="font-serif text-3xl font-bold text-[#0F3325]">Wishlist Tersimpan</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar buket favorit yang Anda simpan untuk momen spesial mendatang.</p>
    </div>

    @if ($wishlistItems->isEmpty())
        <div class="bg-white rounded-3xl border border-[#ECE8DE] p-12 text-center space-y-4">
            <p class="font-serif text-2xl font-bold text-[#0F3325]">Wishlist Masih Kosong</p>
            <p class="text-sm text-gray-500">Klik ikon hati pada kartu produk untuk menyimpan buket pilihan Anda.</p>
            <a href="{{ route('katalog') }}" class="inline-block bg-[#0F3325] text-white font-semibold px-6 py-2.5 rounded-full text-sm">
                Jelajahi Katalog
            </a>
        </div>
    @else
        @php $ids = $wishlistItems->pluck('produk_id')->all(); @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($wishlistItems as $item)
                @if ($item->produk)
                    <x-product-card :produk="$item->produk" :wishlist-ids="$ids" />
                @endif
            @endforeach
        </div>
        {{ $wishlistItems->links() }}
    @endif
</div>
@endsection
