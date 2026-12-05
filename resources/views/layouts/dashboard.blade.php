<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Pengelola — by.kaylaaa E.Craft')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-kaylaaa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/logo-kaylaaa.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F4EE] text-[#162920] antialiased flex">

    {{-- Sidebar --}}
    <aside class="no-print hidden lg:flex flex-col w-64 bg-[#0F3325] text-[#EDE9DE] shrink-0 justify-between">
        <div class="p-5 space-y-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa" class="h-10 w-auto bg-white rounded-xl p-1">
                <div>
                    <p class="font-serif font-bold text-base text-white">by.kaylaaa</p>
                    <p class="text-[10px] uppercase tracking-widest text-[#DCE3B8]">{{ auth()->user()->role?->nama_role }} Panel</p>
                </div>
            </a>

            <nav class="space-y-1 text-sm">
                <a href="{{ route('dashboard.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.index') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                    <span>Ringkasan Dashboard</span>
                </a>
                <a href="{{ route('dashboard.produk.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.produk.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                    <span>Produk &amp; Foto</span>
                </a>
                <a href="{{ route('dashboard.kategori.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.kategori.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                    <span>Kategori Produk</span>
                </a>
                <a href="{{ route('dashboard.pesanan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.pesanan.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                    <span>Pesanan &amp; Pembayaran</span>
                </a>
                <a href="{{ route('dashboard.laporan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.laporan.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                    <span>Laporan &amp; Ekspor</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-white/10">
                        <p class="px-3.5 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#A5B4AC]">Khusus Admin</p>
                        <a href="{{ route('dashboard.pengguna.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.pengguna.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                            <span>Pengguna &amp; Role</span>
                        </a>
                        <a href="{{ route('dashboard.ulasan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('dashboard.ulasan.*') ? 'bg-[#164835] text-white font-semibold' : 'text-[#C7D0CA] hover:bg-[#164835]/60' }}">
                            <span>Moderasi Ulasan</span>
                        </a>
                    </div>
                @endif
            </nav>
        </div>

        <div class="p-5 border-t border-white/10 space-y-2.5 text-xs">
            <a href="{{ route('home') }}" class="block text-center bg-[#DCE3B8] text-[#0F3325] font-semibold py-2.5 rounded-full hover:bg-[#CDD6A3] transition">
                Lihat Etalase Toko
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-center bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-full transition cursor-pointer">
                    Keluar ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Mobile/Tablet Bar --}}
        <header class="no-print bg-white border-b border-[#ECE8DE] px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="lg:hidden font-serif font-bold text-lg text-[#0F3325]">by.kaylaaa</a>
                <h1 class="hidden lg:block font-serif text-xl font-bold text-[#0F3325]">@yield('header', 'Dashboard')</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <div class="flex lg:hidden flex-wrap gap-1.5">
                    <a href="{{ route('dashboard.index') }}" class="px-2.5 py-1 rounded-lg bg-[#F6F4EE]">Ringkasan</a>
                    <a href="{{ route('dashboard.produk.index') }}" class="px-2.5 py-1 rounded-lg bg-[#F6F4EE]">Produk</a>
                    <a href="{{ route('dashboard.kategori.index') }}" class="px-2.5 py-1 rounded-lg bg-[#F6F4EE]">Kategori</a>
                    <a href="{{ route('dashboard.pesanan.index') }}" class="px-2.5 py-1 rounded-lg bg-[#F6F4EE]">Pesanan</a>
                    <a href="{{ route('dashboard.laporan.index') }}" class="px-2.5 py-1 rounded-lg bg-[#F6F4EE]">Laporan</a>
                </div>
                <a href="{{ route('profile') }}" class="px-3.5 py-1.5 rounded-full bg-[#F6F4EE] border border-[#E2DDD0] text-[#0F3325] font-semibold">
                    {{ auth()->user()->name }} ({{ auth()->user()->role?->nama_role }})
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 font-semibold transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        {{-- Flash & Validation Errors --}}
        @if (session('success') || session('error') || $errors->any())
            <div class="no-print px-4 sm:px-8 pt-4 space-y-2">
                @if (session('success'))
                    <div class="bg-[#E8F3EC] border border-[#0F3325]/25 text-[#0F3325] px-4 py-3 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                        <p class="font-semibold mb-1">Periksa input berikut:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>
