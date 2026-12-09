@props(['produk', 'wishlistIds' => []])

@php
    $inWishlist = in_array($produk->id, $wishlistIds, true);
    $hargaEfektif = $produk->hargaEfektif();
    $adaDiskon = $produk->persen_diskon > 0 && $hargaEfektif < $produk->harga;
@endphp

<div data-motion-card class="group bg-white rounded-2xl border border-[#ECE8DE] p-3.5 flex flex-col justify-between shadow-xs hover:shadow-lg transition-shadow duration-200">
    <div>
        {{-- Image container with discount badge & wishlist heart --}}
        <div class="relative bg-[#F5F3EE] rounded-xl aspect-square overflow-hidden flex items-center justify-center p-3 mb-3">
            @if ($adaDiskon)
                <span class="absolute top-2.5 left-2.5 z-10 bg-[#E0523C] text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                    -{{ $produk->persen_diskon }}%
                </span>
            @endif

            @if ($produk->stok <= 0)
                <span class="absolute bottom-2.5 left-2.5 z-10 bg-gray-800/85 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                    Stok Habis
                </span>
            @endif

            @auth
                @if (auth()->user()->isPelanggan())
                    <form method="POST" action="{{ route('wishlist.toggle', $produk) }}" class="absolute top-2.5 right-2.5 z-10">
                        @csrf
                        <button
                            type="submit"
                            title="{{ $inWishlist ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' }}"
                            class="w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow-xs flex items-center justify-center transition cursor-pointer"
                        >
                            <svg class="w-4 h-4 {{ $inWishlist ? 'text-[#E0523C] fill-[#E0523C]' : 'text-gray-500' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </button>
                    </form>
                @endif
            @endauth

            <a href="{{ route('produk.show', $produk->slug) }}" class="w-full h-full flex items-center justify-center">
                <img
                    src="{{ $produk->fotoUtamaUrl() }}"
                    alt="{{ $produk->nama_produk }}"
                    class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
                    loading="lazy"
                >
            </a>
        </div>

        {{-- Category & Stock --}}
        <div class="flex items-center justify-between gap-2 mb-0.5">
            <p class="text-[11px] font-medium text-[#164835]/70 truncate">
                {{ $produk->kategori?->nama_kategori ?? 'Buket Spesial' }}
            </p>
            @if ($produk->stok > 5)
                <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full shrink-0">Stok: {{ $produk->stok }}</span>
            @elseif ($produk->stok > 0)
                <span class="text-[10px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full shrink-0">Sisa {{ $produk->stok }}</span>
            @else
                <span class="text-[10px] font-semibold text-red-700 bg-red-50 px-2 py-0.5 rounded-full shrink-0">Habis</span>
            @endif
        </div>
        <a href="{{ route('produk.show', $produk->slug) }}" class="block font-semibold text-sm text-[#162920] leading-snug line-clamp-2 min-h-[2.5rem] hover:text-[#0F3325]">
            {{ $produk->nama_produk }}
        </a>

        {{-- Rating stars (follows actual review rating) --}}
        <div class="flex items-center gap-1 mt-1.5 mb-2">
            <div class="flex items-center text-amber-400">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="w-3.5 h-3.5 {{ $i <= round($produk->rating_rata) ? 'fill-amber-400 text-amber-400' : 'text-gray-300 fill-gray-200' }}" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endfor
            </div>
            <span class="text-[11px] text-gray-500">({{ number_format($produk->jumlah_terjual) }} terjual)</span>
        </div>
    </div>

    {{-- Price + Direct Checkout & Add to Cart --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-1.5">
        <div class="min-w-0">
            <div class="text-sm sm:text-base font-bold whitespace-nowrap {{ $adaDiskon ? 'text-[#C2412D]' : 'text-[#0F3325]' }}">
                {{ \App\Support\Format::rupiah($hargaEfektif) }}
            </div>
            @if ($adaDiskon)
                <div class="text-[11px] text-gray-400 line-through whitespace-nowrap">
                    {{ \App\Support\Format::rupiah($produk->harga) }}
                </div>
            @endif
        </div>

        @auth
            @if (auth()->user()->isPelanggan())
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <form method="POST" action="{{ route('checkout.direct') }}" class="flex-1 sm:flex-none">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button
                            type="submit"
                            @disabled($produk->stok <= 0)
                            class="w-full sm:w-auto px-3 py-1.5 rounded-full bg-[#E8EFEA] hover:bg-[#D5E4DA] disabled:bg-gray-200 text-[#0F3325] text-xs font-semibold transition cursor-pointer"
                        >
                            Beli
                        </button>
                    </form>
                    <form method="POST" action="{{ route('keranjang.store') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button
                            type="submit"
                            @disabled($produk->stok <= 0)
                            title="Tambah ke Keranjang"
                            class="w-8 h-8 rounded-full bg-[#0F3325] hover:bg-[#164835] disabled:bg-gray-300 text-white flex items-center justify-center transition shadow-xs cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('produk.show', $produk->slug) }}" class="w-9 h-9 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white flex items-center justify-center transition" title="Lihat Detail">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" title="Masuk untuk Belanja" class="w-9 h-9 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </a>
        @endauth
    </div>
</div>
