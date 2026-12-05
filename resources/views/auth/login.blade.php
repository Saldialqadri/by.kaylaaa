@extends('layouts.app')

@section('title', 'Masuk Akun — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-[#ECE8DE] p-7 sm:p-9 shadow-sm space-y-6">
        <div class="text-center space-y-2">
            <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa" class="h-14 w-auto mx-auto">
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0F3325]">Selamat Datang Kembali</h1>
            <p class="text-sm text-gray-500">Masuk untuk mengelola pesanan, keranjang, atau toko Anda.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-[#F6F4EE] border @error('email') border-red-400 @else border-[#E2DDD0] @enderror rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-600 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required class="w-full bg-[#F6F4EE] border @error('password') border-red-400 @else border-[#E2DDD0] @enderror rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-[#0F3325]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('register') }}" class="font-semibold text-[#0F3325] hover:underline">Belum punya akun? Daftar</a>
            </div>

            <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-3 rounded-full text-sm transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        {{-- Demo Accounts Reference --}}
        <!-- <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-2xl p-4 text-xs space-y-1.5">
            <p class="font-bold text-[#0F3325]">Akun Demo Pengujian (Password: <code>password</code>)</p>
            <p><span class="font-semibold">Admin:</span> admin@kaylaacraft.id</p>
            <p><span class="font-semibold">Penjual:</span> penjual@kaylaacraft.id</p>
            <p><span class="font-semibold">Pelanggan:</span> pelanggan@kaylaacraft.id</p>
        </div> -->
    </div>
</div>
@endsection
