<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'by.kaylaaa E.Craft — Toko Buket Hadiah Spesial Makassar')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F6F4EE] text-[#162920] antialiased">

    {{-- Top Announcement Bar --}}
    <div class="no-print bg-[#0F3325] text-[#EDE9DE] text-[11px] sm:text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-6 gap-y-1">
            <span>Gratis Ongkir Order Min. Rp 150.000</span>
            <span class="hidden sm:inline text-white/30">|</span>
            <span>Garansi Buket Rapi &amp; Kartu Ucapan Gratis</span>
            <span class="hidden sm:inline text-white/30">|</span>
            <span>Pembayaran QRIS Gopay &amp; Transfer Aman</span>
        </div>
    </div>

    {{-- Main Header --}}
    <header class="no-print bg-white border-b border-[#ECE8DE] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa E.Craft" class="h-11 w-auto object-contain">
                <div class="hidden sm:block leading-tight">
                    <span class="block font-serif font-bold text-lg text-[#0F3325] tracking-tight">by.kaylaaa</span>
                    <span class="block text-[10px] font-semibold tracking-[0.22em] text-[#164835]/75 uppercase">E.Craft Makassar</span>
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

            {{-- Right Action Buttons --}}
            <div class="flex items-center gap-2 sm:gap-2.5">
                @auth
                    @if (auth()->user()->hasRole('admin', 'penjual'))
                        <a href="{{ route('dashboard.index') }}" class="px-3.5 py-2 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition shadow-xs">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('pelanggan.pesanan.index') }}" class="px-3.5 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition">
                            Pesanan Saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-xs font-semibold transition shadow-xs">
                        Masuk
                    </a>
                @endauth

                <a href="{{ auth()->check() && auth()->user()->isPelanggan() ? route('wishlist.index') : route('login') }}" class="relative px-3.5 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition">
                    <span>Wishlist</span>
                    @if ($globalWishlistCount > 0)
                        <span class="ml-1 inline-flex items-center justify-center bg-[#0F3325] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $globalWishlistCount }}</span>
                    @endif
                </a>

                <a href="{{ auth()->check() && auth()->user()->isPelanggan() ? route('keranjang.index') : route('login') }}" class="relative px-3.5 py-2 rounded-full bg-[#F6F4EE] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] text-xs font-semibold transition">
                    <span>Keranjang</span>
                    @if ($globalCartCount > 0)
                        <span class="ml-1 inline-flex items-center justify-center bg-[#0F3325] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $globalCartCount }}</span>
                    @endif
                </a>

                <button id="mobile-menu-btn" type="button" class="md:hidden px-3 py-2 rounded-full border border-[#E2DDD0] text-xs font-semibold text-[#0F3325] hover:bg-[#F6F4EE]" aria-label="Menu">
                    Menu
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
                        <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') && !request('promo') && !request('kategori') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Katalog</a>
                        <a href="{{ route('katalog', ['promo' => 1]) }}" class="{{ request('promo') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Promo</a>
                        <a href="{{ route('katalog', ['kategori' => 'buket-wisuda']) }}" class="hover:text-[#0F3325]">Buket Wisuda</a>
                        <a href="{{ route('lacak-pesanan') }}" class="{{ request()->routeIs('lacak-pesanan') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Lacak Pesanan</a>
                        @auth
                            @if (auth()->user()->isPelanggan())
                                <a href="{{ route('pelanggan.pesanan.index') }}" class="{{ request()->routeIs('pelanggan.pesanan.*') ? 'text-[#0F3325] font-semibold border-b-2 border-[#0F3325] pb-0.5' : 'hover:text-[#0F3325]' }}">Pesanan Saya</a>
                            @endif
                        @endauth
                    </nav>
                </div>

                @auth
                    <div class="hidden md:flex items-center gap-2 text-xs">
                        <a href="{{ route('profile') }}" class="px-3.5 py-1.5 rounded-full border border-[#E2DDD0] bg-[#F6F4EE] hover:border-[#0F3325] text-[#0F3325] font-semibold transition">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-full border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-semibold transition cursor-pointer">Keluar</button>
                        </form>
                    </div>
                @else
                    <div class="hidden md:flex items-center gap-2 text-xs">
                        <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full border border-[#0F3325]/30 hover:border-[#0F3325] text-[#0F3325] font-semibold transition">Daftar Akun</a>
                    </div>
                @endauth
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

    {{-- Dark Green Footer --}}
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
                <p class="text-xs text-[#DCE3B8]">
                    WhatsApp: 0852-9988-7766 &bull; Makassar, Sulawesi Selatan
                </p>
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

</body>
</html>
