@extends('layouts.app')

@section('title', 'Profil Saya — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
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

        {{-- Form 1: Informasi Pribadi --}}
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <h2 class="text-sm font-bold text-[#0F3325]">Informasi Pribadi</h2>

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
                $openSecurity = $errors->hasAny(['email', 'password']);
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

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white font-semibold px-6 py-2.5 rounded-full text-sm transition cursor-pointer">
                    Simpan Informasi Pribadi
                </button>
                <button type="button" id="toggle-security-btn" onclick="document.getElementById('security-modal').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-[#FAF8F2] hover:bg-[#E8EFEA] border border-[#E2DDD0] text-[#0F3325] font-semibold px-5 py-2.5 rounded-full text-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                    <span>Ganti Email, No. HP &amp; Password</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Popup: Keamanan Akun (Email, No. HP & Password) --}}
<div id="security-modal" class="{{ $openSecurity ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="relative max-w-lg w-full bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-7 shadow-2xl space-y-4" onclick="event.stopPropagation()">
        <div class="flex items-start justify-between gap-3 border-b border-[#F0ECE1] pb-3">
            <div>
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Ganti Email, No. HP &amp; Password</h2>
                <p class="text-xs text-gray-500 mt-0.5">Ubah email login, nomor WhatsApp, atau kata sandi baru Anda.</p>
            </div>
            <button type="button" onclick="document.getElementById('security-modal').classList.add('hidden')" class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700 cursor-pointer transition">
                Tutup
            </button>
        </div>

        <form method="POST" action="{{ route('profile.security') }}" class="space-y-4">
            @csrf
            @method('PUT')

            @if ($errors->hasAny(['email', 'no_telepon', 'password']))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-xs space-y-1">
                    @foreach (['email', 'no_telepon', 'password'] as $field)
                        @foreach ($errors->get($field) as $err)
                            <p>&bull; {{ $err }}</p>
                        @endforeach
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email Akun *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP / WhatsApp *</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
            </div>

            <div id="pw-mismatch-alert" class="hidden bg-amber-50 border border-amber-300 text-amber-800 rounded-xl px-4 py-2.5 text-xs font-semibold">
                Konfirmasi Password Baru tidak sama!!!
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru (Opsional)</label>
                    <input id="sec-password" type="password" name="password" placeholder="Min. 8 karakter" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                    <input id="sec-password-confirm" type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('security-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-full bg-[#F6F4EE] hover:bg-[#ECE8DE] text-gray-700 text-sm font-semibold cursor-pointer transition">
                    Batal
                </button>
                <button type="submit" class="bg-[#0F3325] hover:bg-[#164835] text-white font-semibold px-6 py-2.5 rounded-full text-sm transition cursor-pointer">
                    Perbarui Email &amp; Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pw = document.getElementById('sec-password');
    const pwc = document.getElementById('sec-password-confirm');
    const alertBox = document.getElementById('pw-mismatch-alert');
    if (!pw || !pwc || !alertBox) return;

    function checkMatch() {
        if (pwc.value.length > 0 && pw.value !== pwc.value) {
            alertBox.classList.remove('hidden');
        } else {
            alertBox.classList.add('hidden');
        }
    }

    pw.addEventListener('input', checkMatch);
    pwc.addEventListener('input', checkMatch);
});
</script>
@endsection
