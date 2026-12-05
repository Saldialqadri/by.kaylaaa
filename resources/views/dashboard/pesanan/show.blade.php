@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan ' . $pesanan->kode_pesanan)
@section('header', 'Detail Pesanan ' . $pesanan->kode_pesanan)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('dashboard.pesanan.index') }}" class="text-xs font-semibold text-[#0F3325] hover:underline">&larr; Kembali ke Daftar Pesanan</a>
        <a href="{{ route('dashboard.pesanan.invoice', $pesanan) }}" target="_blank" class="bg-white border border-[#0F3325]/25 text-[#0F3325] text-xs font-semibold px-4 py-2 rounded-full">
            Cetak Invoice
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Item Pesanan</h2>
                <div class="divide-y divide-[#F0ECE1]">
                    @foreach ($pesanan->detailPesanan as $det)
                        <div class="py-3 flex justify-between items-center text-sm">
                            <div>
                                <p class="font-semibold">{{ $det->nama_produk_snapshot }}</p>
                                <p class="text-xs text-gray-500">{{ $det->jumlah }} &times; {{ \App\Support\Format::rupiah($det->harga_satuan) }}</p>
                                @if ($det->catatan_item)
                                    <p class="text-xs text-[#164835]">Catatan: {{ $det->catatan_item }}</p>
                                @endif
                            </div>
                            <span class="font-bold text-[#0F3325]">{{ \App\Support\Format::rupiah($det->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-[#F0ECE1] pt-3 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>{{ \App\Support\Format::rupiah($pesanan->subtotal) }}</span></div>
                    <div class="flex justify-between"><span>Ongkos Kirim</span><span>{{ \App\Support\Format::rupiah($pesanan->ongkir) }}</span></div>
                    <div class="flex justify-between font-bold text-base text-[#0F3325]"><span>Total</span><span>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-2 text-sm">
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Detail Pengiriman &amp; Pembeli</h2>
                <p><strong>Pelanggan Akun:</strong> {{ $pesanan->pelanggan?->nama_lengkap }} ({{ $pesanan->pelanggan?->user?->email }})</p>
                <p><strong>Penerima:</strong> {{ $pesanan->nama_penerima }} ({{ $pesanan->telepon_penerima }})</p>
                <p><strong>Alamat:</strong> {{ $pesanan->alamat_pengiriman }}, {{ $pesanan->kota_pengiriman }}</p>
                @if ($pesanan->catatan_pembeli)
                    <p><strong>Catatan:</strong> {{ $pesanan->catatan_pembeli }}</p>
                @endif
            </div>
        </div>

        <div class="space-y-5">
            @php
                $pembayaran = $pesanan->pembayaran;
                $isLunas = $pembayaran?->status_pembayaran === \App\Models\Pembayaran::STATUS_LUNAS;
                $isCod = $pembayaran?->metode_pembayaran === \App\Models\Pembayaran::METODE_COD;
                $hasProof = ! empty($pembayaran?->bukti_bayar);
            @endphp

            {{-- Update Order Status (Only shown after payment is approved/lunas or COD) --}}
            @if ($isLunas || $isCod)
                <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
                    <h2 class="font-serif text-lg font-bold text-[#0F3325]">Update Status Pesanan</h2>
                    <form method="POST" action="{{ route('dashboard.pesanan.status', $pesanan) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status_pesanan" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
                            @foreach (\App\Models\Pesanan::statusLabels() as $k => $lbl)
                                <option value="{{ $k }}" @selected($pesanan->status_pesanan === $k)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold py-2.5 rounded-full cursor-pointer">
                            Simpan Status Pesanan
                        </button>
                    </form>
                </div>
            @endif

            {{-- Verify Payment --}}
            <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
                <h2 class="font-serif text-lg font-bold text-[#0F3325]">Verifikasi Pembayaran</h2>
                <div class="text-xs space-y-1">
                    <p>Metode: <strong>{{ $pembayaran?->labelMetode() }}</strong></p>
                    <p>Status Saat Ini: <strong>{{ $pembayaran?->labelStatus() }}</strong></p>
                    <p>Referensi: <strong>{{ $pembayaran?->referensi_pembayaran ?? '-' }}</strong></p>
                </div>

                @if ($hasProof)
                    <img src="{{ \App\Support\Format::imageUrl($pembayaran->bukti_bayar) }}" alt="Bukti Bayar" class="w-full max-h-56 object-contain rounded-xl border border-[#E2DDD0] bg-[#FAF8F2]">
                @endif

                @if ($isCod)
                    <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-xl p-3 text-xs font-semibold text-[#0F3325]">
                        Pesanan COD (Bayar di Tempat) — otomatis berstatus Diproses.
                    </div>
                @elseif (! $hasProof && ! $isLunas)
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                        Pelanggan belum mengirimkan bukti pembayaran. Tombol verifikasi akan muncul setelah bukti bayar diunggah.
                    </div>
                @else
                    <form method="POST" action="{{ route('dashboard.pesanan.pembayaran', $pesanan) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status_pembayaran" class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2.5 text-sm">
                            <option value="lunas" @selected($pembayaran?->status_pembayaran === 'lunas')>Setujui (Lunas)</option>
                            <option value="ditolak" @selected($pembayaran?->status_pembayaran === 'ditolak')>Tolak Bukti Pembayaran</option>
                        </select>
                        <textarea name="catatan_verifikasi" rows="2" placeholder="Catatan verifikasi (opsional)..." class="w-full bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">{{ $pembayaran?->catatan_verifikasi }}</textarea>
                        <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold py-2.5 rounded-full cursor-pointer">
                            Simpan Verifikasi Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
