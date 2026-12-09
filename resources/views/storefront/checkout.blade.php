@extends('layouts.app')

@section('title', 'Checkout Pesanan — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="font-serif text-3xl font-bold text-[#0F3325]">Checkout &amp; Pengiriman</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi data penerima dan pilih metode pembayaran yang Anda inginkan.</p>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        {{-- Shipping & Payment Form --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-4">
                <h2 class="font-serif text-xl font-bold text-[#0F3325]">1. Alamat Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Penerima *</label>
                        <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $pelanggan->nama_lengkap) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. WhatsApp / HP Penerima *</label>
                        <input type="text" name="telepon_penerima" value="{{ old('telepon_penerima', $pelanggan->no_telepon) }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kota / Kabupaten Tujuan *</label>
                    <input id="checkout-kota" type="text" name="kota_pengiriman" value="{{ old('kota_pengiriman', $pelanggan->kota ?? 'Makassar') }}" required class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Lengkap Pengiriman *</label>
                    <textarea id="checkout-alamat" name="alamat_pengiriman" rows="3" required placeholder="Nama jalan, nomor rumah, patokan, kelurahan/kecamatan..." class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">{{ old('alamat_pengiriman', $pelanggan->alamat) }}</textarea>
                </div>

                <x-map-picker target-id="checkout-alamat" kota-id="checkout-kota" />

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Pembeli / Isi Kartu Ucapan (Opsional)</label>
                    <textarea name="catatan_pembeli" rows="2" placeholder="Contoh: Kirim jam 10 pagi, isi kartu ucapan: Selamat Wisuda!" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#0F3325]">{{ old('catatan_pembeli') }}</textarea>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 space-y-4">
                <h2 class="font-serif text-xl font-bold text-[#0F3325]">2. Pilih Metode Pembayaran</h2>

                <div class="space-y-3">
                    <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#E2DDD0] bg-[#FAF8F2] hover:border-[#0F3325] cursor-pointer">
                        <input type="radio" name="metode_pembayaran" value="qris" @checked(old('metode_pembayaran', 'qris') === 'qris') class="mt-1 accent-[#0F3325]">
                        <div>
                            <p class="font-bold text-sm text-[#0F3325]">QRIS Gopay Merchant (Instan &amp; Gratis Biaya Admin)</p>
                            <p class="text-xs text-gray-600 mt-0.5">Scan QRIS {{ $penjual?->nama_merchant_qris ?? 'SALDI ALQADRI SYAM, HIBUR' }} melalui Gopay, Dana, OVO, ShopeePay, BCA, BRI, Mandiri, BNI.</p>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#E2DDD0] bg-[#FAF8F2] hover:border-[#0F3325] cursor-pointer">
                        <input type="radio" name="metode_pembayaran" value="transfer_bank" @checked(old('metode_pembayaran') === 'transfer_bank') class="mt-1 accent-[#0F3325]">
                        <div>
                            <p class="font-bold text-sm text-[#0F3325]">Transfer Bank (BCA / BRI / Mandiri)</p>
                            <p class="text-xs text-gray-600 mt-0.5">Transfer manual ke rekening toko dan unggah bukti transfer pada halaman detail pesanan.</p>
                        </div>
                    </label>

                    <label id="cod-option" class="flex items-start gap-3 p-4 rounded-2xl border border-[#E2DDD0] bg-[#FAF8F2] hover:border-[#0F3325] cursor-pointer transition">
                        <input id="cod-radio" type="radio" name="metode_pembayaran" value="cod" @checked(old('metode_pembayaran') === 'cod') class="mt-1 accent-[#0F3325]">
                        <div>
                            <div id="cod-text-wrap" class="transition">
                                <p class="font-bold text-sm text-[#0F3325]">COD - Bayar di Tempat</p>
                                <p class="text-xs text-gray-600 mt-0.5">Bayar tunai saat kurir tiba atau saat pengambilan langsung di Nipa-Nipa (Antang).</p>
                            </div>
                            <p id="cod-notice" class="hidden text-xs font-bold text-amber-700 mt-1.5">COD hanya berlaku untuk daerah Makassar.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <aside class="bg-white rounded-3xl border border-[#ECE8DE] p-6 h-fit space-y-4">
            <h2 class="font-serif text-xl font-bold text-[#0F3325]">Ringkasan Pesanan</h2>

            <div class="space-y-3">
                @foreach ($keranjang->detailKeranjang as $item)
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <img src="{{ $item->produk->fotoUtamaUrl() }}" alt="" class="w-12 h-12 rounded-xl bg-[#F5F3EE] object-contain p-1 shrink-0">
                            <div class="min-w-0">
                                <p class="font-medium text-[#162920] truncate">{{ $item->produk->nama_produk }}</p>
                                <p class="text-xs text-gray-500">{{ $item->jumlah }} &times; {{ \App\Support\Format::rupiah($item->harga_satuan) }}</p>
                            </div>
                        </div>
                        <span class="font-semibold text-[#0F3325] shrink-0">{{ \App\Support\Format::rupiah($item->subtotal()) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-b border-[#F0ECE1] py-3 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal Produk</span>
                    <span class="font-semibold">{{ \App\Support\Format::rupiah($subtotal) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Ongkos Kirim</span>
                    <span class="font-semibold">{{ $ongkir === 0 ? 'Gratis' : \App\Support\Format::rupiah($ongkir) }}</span>
                </div>
            </div>

            <div class="flex justify-between items-center text-lg font-bold text-[#0F3325]">
                <span>Total Bayar</span>
                <span>{{ \App\Support\Format::rupiah($total) }}</span>
            </div>

            <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-3.5 rounded-full text-sm transition cursor-pointer">
                Buat Pesanan Sekarang
            </button>
        </aside>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kotaInput = document.getElementById('checkout-kota');
    const codOption = document.getElementById('cod-option');
    const codRadio = document.getElementById('cod-radio');
    const codTextWrap = document.getElementById('cod-text-wrap');
    const codNotice = document.getElementById('cod-notice');
    const qrisRadio = document.querySelector('input[name="metode_pembayaran"][value="qris"]');

    if (!kotaInput || !codOption || !codRadio || !codNotice) return;

    function toggleCodAvailability() {
        const kota = (kotaInput.value || '').trim().toLowerCase();
        const isMakassar = kota.includes('makassar');

        if (isMakassar) {
            codRadio.disabled = false;
            codOption.classList.remove('bg-gray-100', 'cursor-not-allowed', 'pointer-events-none');
            codOption.classList.add('bg-[#FAF8F2]', 'hover:border-[#0F3325]', 'cursor-pointer');
            if (codTextWrap) codTextWrap.classList.remove('opacity-40', 'blur-[0.5px]');
            codNotice.classList.add('hidden');
        } else {
            if (codRadio.checked && qrisRadio) {
                qrisRadio.checked = true;
            }
            codRadio.disabled = true;
            codOption.classList.add('bg-gray-100', 'cursor-not-allowed', 'pointer-events-none');
            codOption.classList.remove('bg-[#FAF8F2]', 'hover:border-[#0F3325]', 'cursor-pointer');
            if (codTextWrap) codTextWrap.classList.add('opacity-40', 'blur-[0.5px]');
            codNotice.classList.remove('hidden');
        }
    }

    toggleCodAvailability();
    kotaInput.addEventListener('input', toggleCodAvailability);
    kotaInput.addEventListener('change', toggleCodAvailability);
});
</script>
@endsection
