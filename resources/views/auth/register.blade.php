@extends('layouts.app')

@section('title', 'Daftar Pelanggan — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-lg mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl border border-[#ECE8DE] p-7 sm:p-9 shadow-sm space-y-6">
        <div class="text-center space-y-1">
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0F3325]">Buat Akun Pelanggan</h1>
            <p class="text-sm text-gray-500">Daftar gratis untuk mulai memesan buket hadiah pilihan Anda.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label for="no_telepon" class="block text-xs font-semibold text-gray-600 mb-1">No. WhatsApp / HP</label>
                    <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}" required placeholder="0812xxxxxxxx" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="kota" class="block text-xs font-semibold text-gray-600 mb-1">Kota</label>
                    <input id="kota" type="text" name="kota" value="{{ old('kota', 'Makassar') }}" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label for="alamat" class="block text-xs font-semibold text-gray-600 mb-1">Alamat Singkat</label>
                    <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Nama jalan & kecamatan" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-600 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-3 rounded-full text-sm transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-gray-500">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-[#0F3325] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
