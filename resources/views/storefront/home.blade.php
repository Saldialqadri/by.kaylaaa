@extends('layouts.app')

@section('title', 'by.kaylaaa E.Craft — Buket Hadiah Spesial untuk Momen Istimewa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    {{-- 1. HERO BANNER (Single Clean Banner) --}}
    <section class="relative rounded-3xl overflow-hidden shadow-sm border border-[#E5E0D3] bg-[#EDEAE0]">
        <div class="relative min-h-[340px] sm:min-h-[410px] flex items-center">
            <img
                src="{{ asset('images/banners/banner-buket-hadiah.png') }}"
                alt="Buket Hadiah Spesial by.kaylaaa E.Craft"
                class="absolute inset-0 w-full h-full object-cover object-right"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#EDEAE0] via-[#EDEAE0]/92 sm:via-[#EDEAE0]/72 to-transparent"></div>

            {{-- Top-right Promo Ribbon Badge (Desktop/Tablet only so mobile stays clean) --}}
            <div class="hidden sm:block absolute top-0 right-10 bg-[#0F3325] text-white px-4 py-4 rounded-b-2xl shadow-md text-center z-10">
                <span class="block text-[10px] font-semibold tracking-widest uppercase text-[#DCE3B8]">Promo Spesial</span>
                <span class="block text-[11px] uppercase tracking-wide mt-0.5 text-white/80">Hemat Hingga</span>
                <span class="block text-3xl font-bold leading-none mt-0.5">25%</span>
                <span class="block text-[10px] tracking-widest uppercase text-[#DCE3B8] mt-0.5">OFF</span>
            </div>

            <div class="relative z-10 px-6 sm:px-12 py-8 sm:py-10 max-w-xl">
                <span class="sm:hidden inline-block bg-[#0F3325] text-[#DCE3B8] text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
                    Promo Spesial &bull; Hemat Hingga 25%
                </span>
                <h1 data-split-words class="font-serif text-3xl sm:text-5xl font-bold text-[#0F3325] leading-[1.12] tracking-tight">
                    Sempurnakan Momen Istimewa
                </h1>
                <p class="mt-3 text-sm sm:text-base text-[#364A3F] max-w-md leading-relaxed">
                    Temukan buket uang, buket wisuda, buket cokelat, dan hampers custom berkualitas premium — dirangkai khusus untuk orang tersayang.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold px-6 py-3 rounded-full transition shadow-sm">
                        <span>Belanja Sekarang</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('katalog', ['promo' => 1]) }}" class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-[#0F3325] border border-[#0F3325]/25 text-sm font-semibold px-5 py-3 rounded-full transition">
                        Lihat Promo
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-5 text-xs text-[#162920] font-medium">
                    <span>Kualitas Premium</span>
                    <span class="text-[#0F3325]/30">&bull;</span>
                    <span>Harga Bersahabat</span>
                    <span class="text-[#0F3325]/30">&bull;</span>
                    <span>1.000+ Pelanggan Puas</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CATEGORY CIRCLES STRIP (8 Categories + View All) --}}
    <section class="py-2">
        <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-9 gap-4 justify-items-center">
            @foreach ($kategoriList->take(8) as $kat)
                <a href="{{ route('katalog', ['kategori' => $kat->slug]) }}" class="group flex flex-col items-center text-center gap-2 w-full">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white border border-[#E5E0D3] shadow-xs flex items-center justify-center transition group-hover:scale-105 group-hover:border-[#0F3325]">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center" style="background-color: {{ $kat->warna_badge }}">
                            <x-kategori-icon :ikon="$kat->ikon" class="w-6 h-6 sm:w-7 sm:h-7 text-[#0F3325]" />
                        </div>
                    </div>
                    <span class="text-xs font-medium text-[#162920] group-hover:text-[#0F3325] leading-tight">
                        {{ $kat->nama_kategori }}
                    </span>
                </a>
            @endforeach

            <a href="{{ route('katalog') }}" class="group flex flex-col items-center text-center gap-2 w-full">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white border border-[#E5E0D3] shadow-xs flex items-center justify-center transition group-hover:scale-105 group-hover:border-[#0F3325]">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#F2F0EA] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#0F3325]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                        </svg>
                    </div>
                </div>
                <span class="text-xs font-medium text-[#162920] group-hover:text-[#0F3325] leading-tight">Lihat Semua</span>
            </a>
        </div>
    </section>

    {{-- 3. TOP PICKS FOR YOU (5-Card Featured Grid inside Rounded Container) --}}
    <section class="bg-white rounded-3xl border border-[#ECE8DE] p-5 sm:p-7 shadow-xs">
        <div class="flex items-center justify-between gap-4 mb-5">
            <h2 data-split-words class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325]">
                Pilihan Terbaik Untukmu
            </h2>
            <a href="{{ route('katalog', ['promo' => 1]) }}" class="px-4 py-1.5 rounded-full border border-[#0F3325]/25 hover:border-[#0F3325] text-xs font-semibold text-[#0F3325] transition shrink-0">
                Lihat Semua Promo &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($topPicks as $produk)
                <x-product-card :produk="$produk" :wishlist-ids="$wishlistIds" />
            @endforeach
        </div>
    </section>

    {{-- 4. THREE-COLUMN PROMO CARDS --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <a data-motion-card href="{{ route('katalog', ['kategori' => 'hampers-keranjang']) }}" class="group relative rounded-2xl bg-[#E9EFE5] border border-[#DCE4D5] p-6 flex items-center justify-between overflow-hidden min-h-[168px] hover:shadow-md transition">
            <div class="relative z-10 max-w-[58%]">
                <span class="text-xs font-semibold text-[#164835]">Koleksi Terbaru</span>
                <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325] leading-snug mt-1">
                    Buket Bunga &amp; Uang
                </h3>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F3325] mt-3 group-hover:translate-x-1 transition">
                    Belanja Sekarang &rarr;
                </span>
            </div>
            <img src="{{ asset('images/products/keranjang-bunga-uang-50k.png') }}" alt="Keranjang Bunga & Uang" class="w-28 sm:w-32 h-32 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
        </a>

        <a data-motion-card href="{{ route('katalog', ['kategori' => 'buket-wisuda']) }}" class="group relative rounded-2xl bg-[#F3EFE4] border border-[#E6DFCE] p-6 flex items-center justify-between overflow-hidden min-h-[168px] hover:shadow-md transition">
            <div class="relative z-10 max-w-[58%]">
                <span class="text-xs font-semibold text-[#5C4E37]">Momen Wisuda</span>
                <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325] leading-snug mt-1">
                    Rayakan Hari Kelulusan
                </h3>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F3325] mt-3 group-hover:translate-x-1 transition">
                    Belanja Sekarang &rarr;
                </span>
            </div>
            <img src="{{ asset('images/products/buket-wisuda-hijab-snack-uang.png') }}" alt="Buket Wisuda Spesial" class="w-28 sm:w-32 h-32 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
        </a>

        <a data-motion-card href="{{ route('katalog', ['kategori' => 'buket-cokelat']) }}" class="group relative rounded-2xl bg-[#E3EFF6] border border-[#CEE1EE] p-6 flex items-center justify-between overflow-hidden min-h-[168px] hover:shadow-md transition">
            <div class="relative z-10 max-w-[58%]">
                <span class="text-xs font-semibold text-[#1B4A68]">Hadiah Manis</span>
                <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325] leading-snug mt-1">
                    Buket Cokelat &amp; Snack
                </h3>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F3325] mt-3 group-hover:translate-x-1 transition">
                    Belanja Sekarang &rarr;
                </span>
            </div>
            <img src="{{ asset('images/products/buket-cokelat-silverqueen-hitam.png') }}" alt="Buket Cokelat SilverQueen" class="w-28 sm:w-32 h-32 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
        </a>
    </section>

    {{-- 5. PROMO & DISKON TERBAIK (Second Showcase Row) --}}
    @if ($promoProducts->isNotEmpty())
        <section class="bg-white rounded-3xl border border-[#ECE8DE] p-5 sm:p-7 shadow-xs">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325]">
                    Koleksi Buket Promo &amp; Terlaris
                </h2>
                <a href="{{ route('katalog') }}" class="text-xs sm:text-sm font-semibold text-[#0F3325] hover:underline inline-flex items-center gap-1 shrink-0">
                    <span>Jelajahi Semua</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach ($promoProducts as $produk)
                    <x-product-card :produk="$produk" :wishlist-ids="$wishlistIds" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- 6. LOVED BY THOUSANDS (Verified Customer Reviews Section) --}}
    <section class="bg-white rounded-3xl border border-[#ECE8DE] p-5 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <h2 data-split-words class="font-serif text-xl sm:text-2xl font-bold text-[#0F3325]">
                Disukai Ribuan Pelanggan
            </h2>
            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#162920]">
                <span>{{ number_format($avgRating, 1) }}/5 Rating Rata-rata ({{ $totalReviews }} Ulasan)</span>
                <div class="flex text-amber-400">
                    @for ($s = 0; $s < 5; $s++)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($reviews as $ulasan)
                <div data-motion-card class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-5 flex gap-3.5">
                    <div class="w-11 h-11 rounded-full bg-[#0F3325] text-[#DCE3B8] font-bold flex items-center justify-center shrink-0 text-sm">
                        {{ strtoupper(substr($ulasan->pelanggan?->nama_lengkap ?? 'P', 0, 1)) }}
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-1.5">
                            <span class="font-semibold text-sm text-[#162920]">
                                {{ $ulasan->pelanggan?->nama_lengkap ?? 'Pelanggan Setia' }}
                            </span>
                            @if ($ulasan->is_verified_purchase)
                                <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-[#0F3325] text-white text-[10px]" title="Pembeli Terverifikasi">✓</span>
                            @endif
                        </div>
                        <div class="flex text-amber-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $ulasan->rating ? 'fill-amber-400' : 'fill-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">"{{ $ulasan->komentar }}"</p>
                        @if ($ulasan->produk)
                            <a href="{{ route('produk.show', $ulasan->produk->slug) }}" class="inline-block text-[11px] font-medium text-[#0F3325] hover:underline">
                                Produk: {{ Str::limit($ulasan->produk->nama_produk, 34) }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. STAY IN THE LOOP NEWSLETTER BANNER --}}
    <section class="bg-[#0F3325] rounded-3xl px-6 sm:px-10 py-8 text-white flex flex-col lg:flex-row items-center justify-between gap-6 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-white text-[#0F3325] flex items-center justify-center shrink-0 shadow-xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
            </div>
            <div>
                <h2 class="font-serif text-xl sm:text-2xl font-bold">Tetap Terhubung</h2>
                <p class="text-xs sm:text-sm text-[#C7D0CA] max-w-md mt-1">
                    Dapatkan promo eksklusif buket wisuda, koleksi terbaru, dan inspirasi hadiah langsung ke kotak masuk Anda.
                </p>
            </div>
        </div>

        <div class="w-full lg:w-auto lg:min-w-[420px]">
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-2 bg-white p-1.5 rounded-2xl sm:rounded-full">
                @csrf
                <input
                    type="email"
                    name="email"
                    required
                    placeholder="Masukkan alamat email Anda"
                    class="flex-1 px-4 py-2 text-sm text-[#162920] placeholder-gray-400 focus:outline-none rounded-full"
                >
                <button type="submit" class="bg-[#DCE3B8] hover:bg-[#CDD6A3] text-[#0F3325] font-semibold text-sm px-6 py-2.5 rounded-full transition cursor-pointer shrink-0">
                    Berlangganan
                </button>
            </form>
            <p class="text-[11px] text-[#A5B4AC] mt-2 text-center lg:text-left">
                Kami menjaga privasi email Anda. Bisa berhenti berlangganan kapan saja.
            </p>
        </div>
    </section>

    {{-- 8. FOUR TRUST FEATURE BADGES --}}
    <section class="bg-white rounded-2xl border border-[#ECE8DE] px-6 py-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#F6F4EE] text-[#0F3325] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#0F3325]">Gratis Ongkir</h4>
                <p class="text-xs text-gray-500">Order minimal Rp 150.000</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#F6F4EE] text-[#0F3325] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#0F3325]">Garansi Rapi</h4>
                <p class="text-xs text-gray-500">Packing aman hingga tujuan</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#F6F4EE] text-[#0F3325] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#0F3325]">Pembayaran Aman</h4>
                <p class="text-xs text-gray-500">QRIS Gopay &amp; Transfer terverifikasi</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#F6F4EE] text-[#0F3325] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#0F3325]">Layanan Cepat</h4>
                <p class="text-xs text-gray-500">Siap bantu custom buket Anda</p>
            </div>
        </div>
    </section>

</div>
@endsection
