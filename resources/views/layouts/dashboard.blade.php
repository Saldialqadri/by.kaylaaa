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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#B8B9D9] via-[#9D9DC2] to-[#8C8CB3] text-[#1F2033] antialiased flex flex-col lg:flex-row">

    {{-- Slim Glass Icon Sidebar (Desktop >= lg) --}}
    <aside class="no-print hidden lg:flex flex-col items-center justify-between w-20 bg-white/20 backdrop-blur-xl border-r border-white/25 py-6 shrink-0 sticky top-0 h-screen">
        <div class="flex flex-col items-center gap-7">
            {{-- Brand Mark --}}
            <a href="{{ route('dashboard.index') }}" title="by.kaylaaa E.Craft" class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center shadow-sm p-1.5 hover:scale-105 transition">
                <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa" class="w-full h-full object-contain">
            </a>

            {{-- Nav Icons --}}
            <nav class="flex flex-col items-center gap-3">
                <a href="{{ route('dashboard.index') }}" title="Ringkasan Dashboard" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.index') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                </a>
                <a href="{{ route('dashboard.pesanan.index') }}" title="Pesanan & Pembayaran" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.pesanan.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
                </a>
                <a href="{{ route('dashboard.produk.index') }}" title="Produk & Foto" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.produk.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                </a>
                <a href="{{ route('dashboard.kategori.index') }}" title="Kategori Produk" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.kategori.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/></svg>
                </a>
                <a href="{{ route('dashboard.laporan.index') }}" title="Laporan & Ekspor" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.laporan.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard.pengguna.index') }}" title="Pengguna & Role" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.pengguna.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                    </a>
                    <a href="{{ route('dashboard.ulasan.index') }}" title="Moderasi Ulasan" class="w-11 h-11 rounded-full flex items-center justify-center transition {{ request()->routeIs('dashboard.ulasan.*') ? 'bg-white text-[#5B5BD6] shadow-md' : 'text-white/85 hover:bg-white/20' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
                    </a>
                @endif
            </nav>
        </div>

        {{-- Bottom Actions --}}
        <div class="flex flex-col items-center gap-3">
            <a href="{{ route('home') }}" title="Lihat Etalase Toko" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/></svg>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" class="w-11 h-11 rounded-full bg-[#F44D85] hover:bg-[#E03B73] text-white flex items-center justify-center shadow-md transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Header Bar --}}
        <header class="no-print px-4 sm:px-6 lg:px-10 pt-5 pb-3 space-y-3">
            <div class="max-w-[1440px] mx-auto flex flex-wrap md:grid md:grid-cols-[1fr_auto_1fr] items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('dashboard.index') }}" class="lg:hidden w-9 h-9 rounded-xl bg-white flex items-center justify-center p-1 shadow-sm shrink-0">
                        <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa" class="w-full h-full object-contain">
                    </a>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white tracking-tight truncate">
                        @yield('header', 'Dashboard ' . ucfirst(auth()->user()->role?->nama_role ?? 'Pengelola'))
                    </h1>
                </div>

                {{-- Segmented Pill Switcher (Desktop - Locked Center) --}}
                <div class="hidden md:flex items-center justify-center bg-white/25 backdrop-blur-md rounded-full p-1.5 text-sm">
                    <a href="{{ route('dashboard.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.index') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Ringkasan</a>
                    <a href="{{ route('dashboard.pesanan.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.pesanan.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Pesanan</a>
                    <a href="{{ route('dashboard.produk.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.produk.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Produk</a>
                    <a href="{{ route('dashboard.kategori.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.kategori.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Kategori</a>
                    <a href="{{ route('dashboard.laporan.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.laporan.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Laporan</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard.pengguna.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.pengguna.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Pengguna</a>
                        <a href="{{ route('dashboard.ulasan.index') }}" class="px-4 py-2 rounded-full transition {{ request()->routeIs('dashboard.ulasan.*') ? 'bg-white text-[#1F2033] font-bold shadow-sm' : 'text-white hover:bg-white/15 font-medium' }}">Ulasan</a>
                    @endif
                </div>

                {{-- Right Action Buttons --}}
                <div class="flex items-center justify-end gap-2 shrink-0 text-xs">
                    <a href="{{ route('dashboard.produk.create') }}" title="Tambah Produk Baru" class="w-9 h-9 rounded-full bg-white/25 hover:bg-white/35 text-white flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </a>
                    <a href="{{ route('profile') }}" class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-white/25 hover:bg-white/35 text-white font-semibold transition">
                        <span class="w-7 h-7 rounded-full bg-white text-[#5B5BD6] flex items-center justify-center text-xs font-bold uppercase">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        <span class="hidden sm:inline truncate max-w-[110px]">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-full bg-[#F44D85] hover:bg-[#E03B73] text-white font-semibold shadow-sm transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile / Small Tablet Nav Pills --}}
            <div class="md:hidden max-w-[1440px] mx-auto flex flex-wrap gap-1.5 text-xs">
                <a href="{{ route('dashboard.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.index') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Ringkasan</a>
                <a href="{{ route('dashboard.pesanan.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.pesanan.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Pesanan</a>
                <a href="{{ route('dashboard.produk.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.produk.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Produk</a>
                <a href="{{ route('dashboard.kategori.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.kategori.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Kategori</a>
                <a href="{{ route('dashboard.laporan.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.laporan.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Laporan</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard.pengguna.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.pengguna.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Pengguna</a>
                    <a href="{{ route('dashboard.ulasan.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('dashboard.ulasan.*') ? 'bg-white text-[#1F2033] font-semibold shadow-sm' : 'bg-white/20 text-white' }}">Ulasan</a>
                @endif
            </div>
        </header>

        {{-- Flash & Validation Errors --}}
        @if (session('success') || session('error') || $errors->any())
            <div class="no-print max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-10 pt-2 space-y-2">
                @if (session('success'))
                    <div class="bg-white/95 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-2xl text-sm shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-white/95 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-white/95 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm shadow-sm">
                        <p class="font-semibold mb-1">Terdapat kesalahan input:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <main id="dashboard-main" class="max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-10 py-4 pb-10 flex-1 transition-opacity duration-200">
            @yield('content')
        </main>
    </div>

    {{-- Smooth No-Reload Dashboard Navigation --}}
    <script>
    (function () {
        const container = document.getElementById('dashboard-main');
        if (!container) return;

        async function navigateSmooth(url, push = true) {
            try {
                container.style.opacity = '0.55';
                const res = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) {
                    window.location.href = url;
                    return;
                }
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextMain = doc.getElementById('dashboard-main');
                const nextSidebar = doc.querySelector('aside');
                const nextHeader = doc.querySelector('header');

                if (!nextMain) {
                    window.location.href = url;
                    return;
                }

                container.innerHTML = nextMain.innerHTML;
                if (nextSidebar && document.querySelector('aside')) {
                    document.querySelector('aside').innerHTML = nextSidebar.innerHTML;
                }
                if (nextHeader && document.querySelector('header')) {
                    document.querySelector('header').innerHTML = nextHeader.innerHTML;
                }
                document.title = doc.title;
                if (push) {
                    history.pushState({ url }, '', url);
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (e) {
                window.location.href = url;
            } finally {
                container.style.opacity = '1';
            }
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('aside a[href], header nav a[href], header div.md\\:hidden a[href], header div.hidden.md\\:flex a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || link.target === '_blank') return;
            const targetUrl = new URL(href, window.location.origin);
            if (targetUrl.origin !== window.location.origin || !targetUrl.pathname.startsWith('/dashboard')) return;
            e.preventDefault();
            navigateSmooth(targetUrl.href, true);
        });

        window.addEventListener('popstate', function () {
            if (window.location.pathname.startsWith('/dashboard')) {
                navigateSmooth(window.location.href, false);
            }
        });
    })();
    </script>
</body>
</html>
