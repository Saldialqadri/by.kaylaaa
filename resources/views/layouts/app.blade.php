<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'by.kaylaaa E.Craft — Toko Buket Hadiah Spesial Makassar')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-kaylaaa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/logo-kaylaaa.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F6F4EE] text-[#162920] antialiased">

    {{-- Top Announcement Bar --}}
    <div class="no-print bg-[#0F3325] text-[#EDE9DE] text-[11px] sm:text-xs py-1.5 sm:py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-6 gap-y-1 text-center">
            <span>Gratis Ongkir Order Min. Rp 150.000</span>
            <span class="hidden sm:inline text-white/30">|</span>
            <span class="hidden sm:inline">Garansi Buket Rapi &amp; Kartu Ucapan Gratis</span>
            <span class="hidden md:inline text-white/30">|</span>
            <span class="hidden md:inline">Pembayaran QRIS Gopay &amp; Transfer Aman</span>
        </div>
    </div>

    {{-- Main Header --}}
    <header class="no-print bg-white border-b border-[#ECE8DE] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa E.Craft" class="h-9 sm:h-11 w-auto object-contain">
                <div class="leading-tight">
                    <span class="block font-serif font-bold text-sm sm:text-lg text-[#0F3325] tracking-tight">by.kaylaaa</span>
                    <span class="hidden sm:block text-[10px] font-semibold tracking-[0.22em] text-[#164835]/75 uppercase">E.Craft Makassar</span>
                </div>
            </a>

            {{-- Search Pill --}}
            <form action="{{ route('katalog') }}" method="GET" class="hidden md:flex flex-1 max-w-xl items-center bg-[#F6F4EE] border border-[#E2DDD0] rounded-full p-1 pl-4 focus-within:border-[#0F3325] transition">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari buket wisuda, buket uang, cokelat, snack..."
                    class="w-full bg-transparent text-sm text-[#162920] placeholder-gray-400 focus:outline-none"
                >
                <button type="submit" aria-label="Cari Produk" class="bg-[#0F3325] hover:bg-[#164835] text-white rounded-full px-5 py-2 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>
            </form>

            {{-- Right Action Buttons with Clear Icons --}}
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                @auth
                    @if (auth()->user()->hasRole('admin', 'penjual'))
                        <a href="{{ route('dashboard.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('pelanggan.pesanan.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition" title="Pesanan Saya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
                            <span>Pesanan</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                        <span>Masuk</span>
                    </a>
                @endauth

                <a href="{{ auth()->check() && auth()->user()->isPelanggan() ? route('wishlist.index') : route('login') }}" class="hidden sm:inline-flex relative items-center gap-1.5 px-3 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition" title="Wishlist">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                    <span class="hidden lg:inline">Wishlist</span>
                    @if ($globalWishlistCount > 0)
                        <span class="bg-[#0F3325] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $globalWishlistCount }}</span>
                    @endif
                </a>

                <a href="{{ auth()->check() && auth()->user()->isPelanggan() ? route('keranjang.index') : route('login') }}" class="relative inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition" title="Keranjang">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    @if ($globalCartCount > 0)
                        <span class="bg-[#0F3325] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $globalCartCount }}</span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('profile') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition" title="Profil Saya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                        <span class="hidden xl:inline">Profil</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" title="Keluar" class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @endauth

                <button id="mobile-menu-btn" type="button" class="md:hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full border border-[#E2DDD0] bg-[#FAF8F2] text-xs font-semibold text-[#0F3325] hover:bg-[#F6F4EE]" aria-label="Menu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        {{-- Navigation Sub-Bar --}}
        <div class="border-t border-[#F0ECE1] bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    {{-- All Categories Dropdown --}}
                    <div class="relative">
                        <button id="all-categories-btn" type="button" class="bg-[#0F3325] hover:bg-[#164835] text-white text-xs sm:text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                            <span>Semua Kategori</span>
                        </button>
                        <div id="all-categories-menu" class="hidden absolute left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-[#ECE8DE] py-2 z-50">
                            @foreach ($navCategories as $kat)
                                <a href="{{ route('katalog', ['kategori' => $kat->slug]) }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-[#F6F4EE] hover:text-[#0F3325]">
                                    <span class="w-7 h-7 rounded-full flex items-center justify-center" style="background-color: {{ $kat->warna_badge }}">
                                        <x-kategori-icon :ikon="$kat->ikon" class="w-4 h-4 text-[#0F3325]" />
                                    </span>
                                    <span>{{ $kat->nama_kategori }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Horizontal Nav Links --}}
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-700">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Beranda</a>
                        <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Katalog</a>
                        <a href="{{ route('katalog', ['kategori' => 'buket-wisuda']) }}" class="hover:text-[#0F3325]">Buket Wisuda</a>
                        <a href="{{ route('lacak-pesanan') }}" class="{{ request()->routeIs('lacak-pesanan') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Lacak Pesanan</a>
                        @auth
                            @if (auth()->user()->isPelanggan())
                                <a href="{{ route('pelanggan.pesanan.index') }}" class="{{ request()->routeIs('pelanggan.pesanan.*') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Pesanan Saya</a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs">
                    <a href="https://wa.me/6281354774836" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-2.5 sm:px-3.5 py-1.5 rounded-full bg-[#E8F3EC] hover:bg-[#D5E9DC] text-[#0F3325] font-semibold transition">
                        <svg class="w-3.5 h-3.5 text-[#168A45]" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.8 14.12c-.25.7-1.44 1.34-2 1.42-.51.08-1.15.11-1.86-.12-.43-.14-.98-.32-1.69-.63-2.98-1.29-4.93-4.3-5.08-4.5-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.84 2.07.91 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.18 1.45Z"/></svg>
                        <span class="hidden sm:inline">Chat Penjual</span>
                        <span class="sm:hidden">WA</span>
                    </a>
                    <a href="https://instagram.com/by.kaylaaa_" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-2.5 sm:px-3.5 py-1.5 rounded-full bg-[#FAF0F4] hover:bg-[#F4DFEA] border border-[#EED3E0] text-[#7A2048] font-semibold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        <span class="hidden sm:inline">@by.kaylaaa_</span>
                        <span class="sm:hidden">IG</span>
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="hidden md:inline-block px-4 py-1.5 rounded-full border border-[#0F3325]/30 hover:border-[#0F3325] text-[#0F3325] font-semibold transition">Daftar Akun</a>
                    @endguest
                </div>
            </div>

            {{-- Mobile Search & Drawer --}}
            <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-[#ECE8DE] px-4 py-3 space-y-3 bg-[#FAF8F2]">
                <form action="{{ route('katalog') }}" method="GET" class="flex items-center bg-white border border-[#E2DDD0] rounded-full p-1 pl-3">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari buket..." class="w-full text-sm focus:outline-none">
                    <button type="submit" class="bg-[#0F3325] text-white rounded-full px-4 py-1.5 text-xs font-medium">Cari</button>
                </form>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg bg-white">Beranda</a>
                    <a href="{{ route('katalog') }}" class="px-3 py-1.5 rounded-lg bg-white">Katalog</a>
                    <a href="{{ route('katalog', ['promo' => 1]) }}" class="px-3 py-1.5 rounded-lg bg-white">Promo</a>
                    <a href="{{ route('lacak-pesanan') }}" class="px-3 py-1.5 rounded-lg bg-white">Lacak Pesanan</a>
                    @auth
                        <a href="{{ route('profile') }}" class="px-3 py-1.5 rounded-lg bg-white">Profil Saya</a>
                        @if (auth()->user()->hasRole('admin', 'penjual'))
                            <a href="{{ route('dashboard.index') }}" class="px-3 py-1.5 rounded-lg bg-[#0F3325] text-white">Dashboard</a>
                        @else
                            <a href="{{ route('pelanggan.pesanan.index') }}" class="px-3 py-1.5 rounded-lg bg-white">Pesanan Saya</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Alerts / Flash Messages --}}
    @if (session('success') || session('error') || $errors->any())
        <div class="no-print max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
            @if (session('success'))
                <div class="bg-[#E8F3EC] border border-[#0F3325]/25 text-[#0F3325] px-4 py-3 rounded-xl text-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Dark Green Footer (Hidden on Profile Page for Clean Layout) --}}
    @if (!request()->routeIs('profile'))
    <footer class="no-print bg-[#0F3325] text-[#E6E2D6] mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
            <div class="lg:col-span-2 space-y-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa E.Craft" class="h-12 w-auto bg-white/95 rounded-xl p-1">
                    <div>
                        <p class="font-serif font-bold text-xl text-white">by.kaylaaa E.Craft</p>
                        <p class="text-[11px] tracking-widest uppercase text-[#DCE3B8]">Hadiah Manis Penuh Makna</p>
                    </div>
                </div>
                <p class="text-sm text-[#C7D0CA] max-w-sm leading-relaxed">
                    Toko buket hadiah terpercaya di Makassar, Nipa-Nipa (Antang). Menyediakan buket uang, buket wisuda, buket cokelat, dan hampers custom dengan kualitas terbaik.
                </p>
                <div class="flex flex-wrap items-center gap-3 text-xs text-[#DCE3B8]">
                    <a href="https://wa.me/6281354774836" target="_blank" rel="noopener" class="hover:underline">WhatsApp: 0813-5477-4836</a>
                    <span>&bull;</span>
                    <a href="https://instagram.com/by.kaylaaa_" target="_blank" rel="noopener" class="hover:underline">IG: @by.kaylaaa_</a>
                </div>
            </div>

            <div>
                <h4 class="font-semibold text-white text-sm mb-3">Belanja</h4>
                <ul class="space-y-2 text-xs sm:text-sm text-[#C7D0CA]">
                    <li><a href="{{ route('katalog') }}" class="hover:text-white">Semua Kategori</a></li>
                    <li><a href="{{ route('katalog', ['sort' => 'terbaru']) }}" class="hover:text-white">Koleksi Terbaru</a></li>
                    <li><a href="{{ route('katalog', ['sort' => 'terlaris']) }}" class="hover:text-white">Buket Terlaris</a></li>
                    <li><a href="{{ route('katalog', ['promo' => 1]) }}" class="hover:text-white">Promo Spesial</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-white text-sm mb-3">Layanan Pelanggan</h4>
                <ul class="space-y-2 text-xs sm:text-sm text-[#C7D0CA]">
                    <li><a href="{{ route('lacak-pesanan') }}" class="hover:text-white">Lacak Pesanan</a></li>
                    @auth
                        @if (auth()->user()->isPelanggan())
                            <li><a href="{{ route('pelanggan.pesanan.index') }}" class="hover:text-white">Riwayat Pesanan</a></li>
                            <li><a href="{{ route('keranjang.index') }}" class="hover:text-white">Keranjang Belanja</a></li>
                        @elseif (auth()->user()->hasRole('admin', 'penjual'))
                            <li><a href="{{ route('dashboard.index') }}" class="hover:text-white">Panel Pengelola</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-white">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">Daftar Pelanggan</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-white text-sm mb-3">Pembayaran Resmi</h4>
                <div class="bg-[#164835] border border-white/10 rounded-xl p-3 space-y-2">
                    <p class="text-xs font-semibold text-[#DCE3B8]">QRIS Gopay Merchant</p>
                    <p class="text-[11px] text-white/90">SALDI ALQADRI SYAM, HIBUR</p>
                    <p class="text-[10px] text-white/60">NMID: ID1026496253760</p>
                    <p class="text-[11px] text-[#C7D0CA]">Mendukung Gopay, BCA, BRI, Mandiri, BNI &amp; seluruh e-wallet.</p>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#A5B4AC]">
                <p>&copy; {{ date('Y') }} by.kaylaaa E.Craft. Hak cipta dilindungi.</p>
                <p>Makassar, Nipa-Nipa (Antang) &bull; Indonesia</p>
            </div>
        </div>
    </footer>
    @endif

</body>
</html>
