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

    <x-order-progress :pesanan="$pesanan" :show-chat="false" />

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
                $statusLabels = \App\Models\Pesanan::statusLabels();
                $nextStatus = match ($pesanan->status_pesanan) {
                    \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN => \App\Models\Pesanan::STATUS_DIPROSES,
                    \App\Models\Pesanan::STATUS_DIPROSES => \App\Models\Pesanan::STATUS_DIKIRIM,
                    \App\Models\Pesanan::STATUS_DIKIRIM => \App\Models\Pesanan::STATUS_SELESAI,
                    default => null,
                };
            @endphp

            {{-- Update Order Status --}}
            @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                <div class="bg-red-50 border border-red-200 rounded-2xl p-5 text-sm font-semibold text-red-700">
                    Pesanan ini telah dibatalkan.
                </div>
            @elseif ($isLunas || $isCod)
                <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
                    <h2 class="font-serif text-lg font-bold text-[#0F3325]">Update Status Pesanan</h2>
                    @if ($nextStatus !== null)
                        <form method="POST" action="{{ route('dashboard.pesanan.status', $pesanan) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_pesanan" value="{{ $nextStatus }}">
                            <button type="submit" class="w-full bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold py-2.5 rounded-full cursor-pointer transition">
                                Ubah ke "{{ $statusLabels[$nextStatus] ?? $nextStatus }}"
                            </button>
                        </form>
                    @else
                        <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-xl p-3 text-xs font-semibold text-[#0F3325]">
                            Pesanan sudah selesai.
                        </div>
                    @endif

                    @if ($pesanan->status_pesanan !== \App\Models\Pesanan::STATUS_SELESAI)
                        <form method="POST" action="{{ route('dashboard.pesanan.status', $pesanan) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')" class="pt-2 border-t border-[#F0ECE1]">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_DIBATALKAN }}">
                            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-sm font-semibold py-2.5 rounded-full cursor-pointer transition">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            {{-- Verify Payment --}}
            @if ($isLunas)
                @if ($hasProof)
                    <div class="bg-white rounded-2xl border border-[#ECE8DE] p-5">
                        <button type="button" onclick="document.getElementById('bukti-modal').classList.remove('hidden')" class="w-full bg-[#E8F3EC] hover:bg-[#D5E9DC] text-[#0F3325] text-sm font-semibold py-2.5 rounded-full cursor-pointer transition">
                            Lihat Bukti Pembayaran
                        </button>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl border border-[#ECE8DE] p-6 space-y-4">
                    <h2 class="font-serif text-lg font-bold text-[#0F3325]">Verifikasi Pembayaran</h2>
                    <div class="text-xs space-y-1">
                        <p>Metode: <strong>{{ $pembayaran?->labelMetode() }}</strong></p>
                        <p>Status Saat Ini: <strong>{{ $pembayaran?->labelStatus() }}</strong></p>
                        <p>Referensi: <strong>{{ $pembayaran?->referensi_pembayaran ?? '-' }}</strong></p>
                    </div>

                    @if ($hasProof)
                        <button type="button" onclick="document.getElementById('bukti-modal').classList.remove('hidden')" class="block w-full text-left group cursor-zoom-in">
                            <img src="{{ \App\Support\Format::imageUrl($pembayaran->bukti_bayar) }}" alt="Bukti Bayar" class="w-full max-h-56 object-contain rounded-xl border border-[#E2DDD0] bg-[#FAF8F2] group-hover:opacity-90 transition">
                            <span class="block text-[11px] text-center text-[#0F3325] font-semibold mt-1">Klik gambar untuk memperbesar</span>
                        </button>
                    @endif

                    @if ($isCod)
                        <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-xl p-3 text-xs font-semibold text-[#0F3325]">
                            Pesanan COD (Bayar di Tempat) — otomatis berstatus Diproses.
                        </div>
                    @elseif (! $hasProof)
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
            @endif
        </div>
    </div>
</div>

@if ($hasProof)
    <div id="bukti-modal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
        <div class="relative max-w-2xl w-full bg-white rounded-2xl p-4 space-y-3" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between">
                <p class="text-sm font-bold text-[#0F3325]">Bukti Pembayaran — {{ $pesanan->kode_pesanan }}</p>
                <button type="button" onclick="document.getElementById('bukti-modal').classList.add('hidden')" class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-xs font-semibold cursor-pointer">Tutup</button>
            </div>
            <img src="{{ \App\Support\Format::imageUrl($pembayaran->bukti_bayar) }}" alt="Bukti Pembayaran" class="w-full max-h-[75vh] object-contain rounded-xl bg-[#FAF8F2]">
        </div>
    </div>
@endif
@endsection
