@extends('layouts.app')

@section('title', $produk->nama_produk . ' — by.kaylaaa E.Craft')

@section('content')
@php
    $hargaEfektif = $produk->hargaEfektif();
    $adaDiskon = $produk->persen_diskon > 0 && $hargaEfektif < $produk->harga;
    $inWishlist = in_array($produk->id, $wishlistIds, true);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-gray-500 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#0F3325]">Beranda</a>
        <span>/</span>
        <a href="{{ route('katalog', ['kategori' => $produk->kategori?->slug]) }}" class="hover:text-[#0F3325]">{{ $produk->kategori?->nama_kategori }}</a>
        <span>/</span>
        <span class="text-[#0F3325] font-medium truncate">{{ $produk->nama_produk }}</span>
    </nav>

    {{-- Main Product Card --}}
    <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Gallery --}}
        <div class="space-y-3">
            <div class="relative bg-[#F5F3EE] rounded-2xl aspect-square flex items-center justify-center p-6 overflow-hidden">
                @if ($adaDiskon)
                    <span class="absolute top-4 left-4 bg-[#E0523C] text-white text-xs font-bold px-3 py-1 rounded-full">
                        Hemat {{ $produk->persen_diskon }}%
                    </span>
                @endif
                <img id="main-product-photo" src="{{ $produk->fotoUtamaUrl() }}" alt="{{ $produk->nama_produk }}" class="max-h-full max-w-full object-contain">
            </div>

            @if ($produk->fotoProduk->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($produk->fotoProduk as $foto)
                        <button
                            type="button"
                            onclick="document.getElementById('main-product-photo').src='{{ \App\Support\Format::imageUrl($foto->path_foto) }}'"
                            class="bg-[#F5F3EE] rounded-xl aspect-square p-2 border border-transparent hover:border-[#0F3325] transition cursor-pointer overflow-hidden"
                        >
                            <img src="{{ \App\Support\Format::imageUrl($foto->path_foto) }}" alt="{{ $foto->alt_text }}" class="w-full h-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info & Add to Cart --}}
        <div class="flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-block bg-[#E8EFEA] text-[#0F3325] text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $produk->kategori?->nama_kategori }}
                    </span>
                    <span class="text-xs text-gray-500">Kode: {{ $produk->kode_produk }}</span>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0F3325] leading-snug">
                    {{ $produk->nama_produk }}
                </h1>

                <div class="flex items-center gap-3 text-sm">
                    <div class="flex items-center gap-1 text-amber-400">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($produk->rating_rata) ? 'fill-amber-400' : 'fill-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                        <span class="text-[#162920] font-semibold ml-1">{{ number_format($produk->rating_rata, 1) }}</span>
                    </div>
                    <span class="text-gray-300">|</span>
                    <span class="text-gray-600">{{ $produk->jumlah_ulasan }} Ulasan</span>
                    <span class="text-gray-300">|</span>
                    <span class="text-gray-600">{{ $produk->jumlah_terjual }} Terjual</span>
                </div>

                <div class="bg-[#FAF8F2] rounded-2xl p-4 border border-[#ECE8DE]">
                    <div class="flex items-baseline gap-3">
                        <span class="text-2xl sm:text-3xl font-bold {{ $adaDiskon ? 'text-[#C2412D]' : 'text-[#0F3325]' }}">
                            {{ \App\Support\Format::rupiah($hargaEfektif) }}
                        </span>
                        @if ($adaDiskon)
                            <span class="text-sm text-gray-400 line-through">
                                {{ \App\Support\Format::rupiah($produk->harga) }}
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-2.5">
                        @if ($produk->stok > 5)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                Stok Tersedia: {{ $produk->stok }} pcs
                            </span>
                        @elseif ($produk->stok > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                                Stok Terbatas: Sisa {{ $produk->stok }} pcs
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                Stok Habis
                            </span>
                        @endif
                        <span class="text-xs text-gray-500">&bull; Berat: {{ $produk->berat_gram }} gram</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <h3 class="text-sm font-bold text-[#0F3325]">Deskripsi Produk</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $produk->deskripsi }}</p>
                </div>

                @if ($produk->spesifikasi)
                    <div class="space-y-2">
                        <h3 class="text-sm font-bold text-[#0F3325]">Detail &amp; Isi Rangkaian</h3>
                        <div class="text-sm text-gray-700 whitespace-pre-line bg-[#FAF8F2] rounded-xl p-3.5 border border-[#ECE8DE]">{{ $produk->spesifikasi }}</div>
                    </div>
                @endif
            </div>

            {{-- Action Form --}}
            <div class="pt-4 border-t border-[#ECE8DE] space-y-3">
                @auth
                    @if (auth()->user()->isPelanggan())
                        <form method="POST" action="{{ route('keranjang.store') }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah</label>
                                    <input type="number" name="jumlah" value="1" min="1" max="{{ max(1, $produk->stok) }}" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-[#0F3325]">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Kartu Ucapan / Warna Wrap</label>
                                    <input type="text" name="catatan_item" placeholder="Contoh: Selamat Wisuda! Wrap pink muda" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <button type="submit" @disabled($produk->stok <= 0) class="flex-1 bg-[#E8EFEA] hover:bg-[#D5E4DA] disabled:bg-gray-200 text-[#0F3325] font-semibold py-3 px-6 rounded-full transition cursor-pointer">
                                    {{ $produk->stok > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                </button>
                                <button type="submit" formaction="{{ route('checkout.direct') }}" @disabled($produk->stok <= 0) class="flex-1 bg-[#0F3325] hover:bg-[#164835] disabled:bg-gray-300 text-white font-semibold py-3 px-6 rounded-full transition cursor-pointer">
                                    Beli Sekarang
                                </button>
                            </div>
                        </form>

                        <a href="https://wa.me/6281354774836?text={{ urlencode('Halo by.kaylaaa E.Craft, saya tertarik dengan produk: ' . $produk->nama_produk) }}" target="_blank" rel="noopener" class="block text-center w-full border border-[#0F3325]/25 hover:border-[#0F3325] text-[#0F3325] font-semibold py-2.5 px-5 rounded-full text-sm transition">
                            Chat Penjual via WhatsApp
                        </a>

                        <form method="POST" action="{{ route('wishlist.toggle', $produk) }}">
                            @csrf
                            <button type="submit" class="w-full border border-[#0F3325]/25 hover:border-[#0F3325] text-[#0F3325] font-semibold py-2.5 px-5 rounded-full text-sm transition cursor-pointer">
                                {{ $inWishlist ? '♥ Tersimpan di Wishlist (Hapus)' : '♡ Simpan ke Wishlist' }}
                            </button>
                        </form>
                    @else
                        <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-xl p-3 text-xs text-gray-600">
                            Anda sedang masuk sebagai <strong>{{ auth()->user()->role?->nama_role }}</strong>. Fitur keranjang tersedia untuk akun Pelanggan.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-3 px-6 rounded-full transition">
                        Masuk Untuk Memesan
                    </a>
                @endauth

                <div class="flex items-center justify-between text-xs text-gray-500 pt-2">
                    <span>Penjual: <strong class="text-[#0F3325]">{{ $produk->penjual?->nama_toko }}</strong></span>
                    <span>Lokasi: {{ $produk->penjual?->kota ?? 'Makassar' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Reviews & Review Form --}}
    <section class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-serif text-2xl font-bold text-[#0F3325]">Ulasan Pelanggan ({{ $produk->jumlah_ulasan }})</h2>
                <p class="text-sm text-gray-500">Rating rata-rata {{ number_format($produk->rating_rata, 1) }} dari 5.0 bintang</p>
            </div>
        </div>

        @auth
            @if (auth()->user()->isPelanggan())
                <form method="POST" action="{{ route('ulasan.store', $produk) }}" class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-5 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-[#0F3325]">Tulis Ulasan Anda</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Rating</label>
                            <select name="rating" class="w-full bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[#0F3325]">
                                <option value="5">★★★★★ (5 - Sangat Bagus)</option>
                                <option value="4">★★★★☆ (4 - Bagus)</option>
                                <option value="3">★★★☆☆ (3 - Cukup)</option>
                                <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Komentar Ulasan</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" name="komentar" value="{{ old('komentar') }}" placeholder="Bagikan pengalaman Anda dengan buket ini..." class="flex-1 bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[#0F3325]" required>
                                <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-5 py-2 rounded-xl transition cursor-pointer shrink-0">
                                    Kirim Ulasan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        @endauth

        <div class="space-y-4">
            @forelse ($ulasanList as $ulasan)
                <div class="border-b border-[#F0ECE1] pb-4 last:border-b-0 last:pb-0 flex gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E8EFEA] text-[#0F3325] font-bold flex items-center justify-center shrink-0 text-sm">
                        {{ strtoupper(substr($ulasan->pelanggan?->nama_lengkap ?? 'P', 0, 1)) }}
                    </div>
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-sm text-[#162920]">{{ $ulasan->pelanggan?->nama_lengkap ?? 'Pelanggan' }}</span>
                            @if ($ulasan->is_verified_purchase)
                                <span class="text-[10px] font-semibold bg-[#E8F3EC] text-[#0F3325] px-2 py-0.5 rounded-full">Pembeli Terverifikasi</span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $ulasan->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="flex text-amber-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $ulasan->rating ? 'fill-amber-400' : 'fill-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-sm text-gray-700">{{ $ulasan->komentar }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>

        {{ $ulasanList->links() }}
    </section>

    {{-- Related Products --}}
    @if ($relatedProduk->isNotEmpty())
        <section class="space-y-4">
            <h2 class="font-serif text-2xl font-bold text-[#0F3325]">Produk Serupa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($relatedProduk as $rel)
                    <x-product-card :produk="$rel" :wishlist-ids="$wishlistIds" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
