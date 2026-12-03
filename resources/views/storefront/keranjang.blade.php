@extends('layouts.app')

@section('title', 'Keranjang Belanja — by.kaylaaa E.Craft')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="font-serif text-3xl font-bold text-[#0F3325]">Keranjang Belanja</h1>
        <p class="text-sm text-gray-500 mt-1">Periksa kembali pilihan buket dan catatan kartu ucapan Anda sebelum checkout.</p>
    </div>

    @if ($keranjang->detailKeranjang->isEmpty())
        <div class="bg-white rounded-3xl border border-[#ECE8DE] p-12 text-center space-y-4">
            <p class="font-serif text-2xl font-bold text-[#0F3325]">Keranjang Anda Masih Kosong</p>
            <p class="text-sm text-gray-500 max-w-md mx-auto">Yuk jelajahi katalog buket uang, buket wisuda, dan buket cokelat spesial kami!</p>
            <a href="{{ route('katalog') }}" class="inline-block bg-[#0F3325] hover:bg-[#164835] text-white font-semibold px-7 py-3 rounded-full text-sm transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Items --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach ($keranjang->detailKeranjang as $item)
                    <div class="bg-white rounded-2xl border border-[#ECE8DE] p-4 sm:p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('produk.show', $item->produk->slug) }}" class="w-20 h-20 rounded-xl bg-[#F5F3EE] p-2 shrink-0 flex items-center justify-center">
                                <img src="{{ $item->produk->fotoUtamaUrl() }}" alt="{{ $item->produk->nama_produk }}" class="max-h-full max-w-full object-contain">
                            </a>
                            <div class="space-y-1">
                                <p class="text-[11px] font-medium text-[#164835]/70">{{ $item->produk->kategori?->nama_kategori }}</p>
                                <a href="{{ route('produk.show', $item->produk->slug) }}" class="font-semibold text-sm sm:text-base text-[#0F3325] hover:underline">
                                    {{ $item->produk->nama_produk }}
                                </a>
                                <p class="text-sm font-bold text-[#0F3325]">{{ \App\Support\Format::rupiah($item->harga_satuan) }} <span class="text-xs font-normal text-gray-500">/ pcs</span></p>
                                @if ($item->catatan_item)
                                    <p class="text-xs text-gray-500">Catatan: {{ $item->catatan_item }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                            <form method="POST" action="{{ route('keranjang.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ max(1, $item->produk->stok) }}" class="w-16 bg-[#F6F4EE] border border-[#E2DDD0] rounded-xl px-2.5 py-1.5 text-sm text-center font-semibold">
                                <button type="submit" class="text-xs font-semibold bg-[#E8EFEA] text-[#0F3325] hover:bg-[#D5E4DA] px-3 py-2 rounded-xl transition cursor-pointer">
                                    Perbarui
                                </button>
                            </form>

                            <div class="text-right min-w-[100px]">
                                <p class="text-sm font-bold text-[#0F3325]">{{ \App\Support\Format::rupiah($item->subtotal()) }}</p>
                            </div>

                            <form method="POST" action="{{ route('keranjang.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <aside class="bg-white rounded-3xl border border-[#ECE8DE] p-6 h-fit space-y-5">
                <h2 class="font-serif text-xl font-bold text-[#0F3325]">Ringkasan Belanja</h2>

                @if ($subtotal < $freeShippingMin)
                    <div class="bg-[#FAF8F2] border border-[#ECE8DE] rounded-xl p-3 text-xs text-gray-600">
                        Tambah belanja <strong>{{ \App\Support\Format::rupiah($freeShippingMin - $subtotal) }}</strong> lagi untuk mendapatkan <strong>Gratis Ongkir</strong>!
                    </div>
                @else
                    <div class="bg-[#E8F3EC] border border-[#0F3325]/20 rounded-xl p-3 text-xs font-semibold text-[#0F3325]">
                        ✓ Selamat! Pesanan Anda memenuhi syarat Gratis Ongkir.
                    </div>
                @endif

                <div class="space-y-2 text-sm border-t border-b border-[#F0ECE1] py-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal ({{ $keranjang->totalItem() }} item)</span>
                        <span class="font-semibold">{{ \App\Support\Format::rupiah($subtotal) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Estimasi Ongkos Kirim</span>
                        <span class="font-semibold">{{ $ongkirEstimasi === 0 ? 'Gratis' : \App\Support\Format::rupiah($ongkirEstimasi) }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center text-lg font-bold text-[#0F3325]">
                    <span>Total Estimasi</span>
                    <span>{{ \App\Support\Format::rupiah($subtotal + $ongkirEstimasi) }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="block text-center w-full bg-[#0F3325] hover:bg-[#164835] text-white font-semibold py-3.5 rounded-full text-sm transition">
                    Lanjut ke Checkout &rarr;
                </a>
            </aside>
        </div>
    @endif
</div>
@endsection
