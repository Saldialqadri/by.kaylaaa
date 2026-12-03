@extends('layouts.app')

@section('title', 'Profil Saya — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0ECE1] pb-4">
            <div>
                <h1 class="font-serif text-2xl font-bold text-[#0F3325]">Pengaturan Profil Akun</h1>
                <p class="text-xs text-gray-500 mt-0.5">{{ $user->email }} &bull; Peran: <strong class="text-[#0F3325]">{{ $user->role?->nama_role }}</strong></p>
            </div>
            @if ($user->isPelanggan())
                <a href="{{ route('pelanggan.pesanan.index') }}" class="text-xs font-semibold text-[#0F3325] hover:underline">Lihat Riwayat Pesanan &rarr;</a>
            @else
                <a href="{{ route('dashboard.index') }}" class="text-xs font-semibold text-[#0F3325] hover:underline">Buka Dashboard &rarr;</a>
            @endif
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            @php
                $alamat = $user->pelanggan?->alamat ?? $user->penjual?->alamat_toko ?? '';
                $kota = $user->pelanggan?->kota ?? $user->penjual?->kota ?? 'Makassar';
                $kodePos = $user->pelanggan?->kode_pos ?? '';
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kota / Kabupaten</label>
                    <input id="profile-kota" type="text" name="kota" value="{{ old('kota', $kota) }}" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Pos</label>
                    <input type="text" name="kode_pos" value="{{ old('kode_pos', $kodePos) }}" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Lengkap</label>
                <textarea id="profile-alamat" name="alamat" rows="2" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">{{ old('alamat', $alamat) }}</textarea>
            </div>

            <x-map-picker target-id="profile-alamat" kota-id="profile-kota" />

            <div class="border-t border-[#F0ECE1] pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white font-semibold px-6 py-2.5 rounded-full text-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
