<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $pesanan->kode_pesanan }} — by.kaylaaa E.Craft</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 p-4 sm:p-8 text-gray-900">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 p-6 sm:p-10 shadow-sm print-clean space-y-6">
        <div class="no-print flex items-center justify-between border-b border-gray-100 pb-4">
            <a href="{{ url()->previous() }}" class="text-xs font-semibold text-[#0F3325] hover:underline">&larr; Kembali</a>
            <button onclick="window.print()" class="bg-[#0F3325] text-white text-xs font-semibold px-5 py-2 rounded-full cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        <div class="flex flex-wrap justify-between items-start gap-4 border-b border-gray-200 pb-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/brand/logo-kaylaaa.png') }}" alt="by.kaylaaa" class="h-12 w-auto">
                <div>
                    <h1 class="text-xl font-bold text-[#0F3325]">{{ $pesanan->penjual?->nama_toko ?? 'by.kaylaaa E.Craft' }}</h1>
                    <p class="text-xs text-gray-500">{{ $pesanan->penjual?->alamat_toko }}</p>
                    <p class="text-xs text-gray-500">WhatsApp: {{ $pesanan->penjual?->no_whatsapp }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Invoice Pesanan</p>
                <p class="text-lg font-bold text-[#0F3325]">{{ $pesanan->kode_pesanan }}</p>
                <p class="text-xs text-gray-500">{{ \App\Support\Format::tanggal($pesanan->tanggal_pesanan) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Ditujukan Kepada</p>
                <p class="font-bold mt-1">{{ $pesanan->nama_penerima }}</p>
                <p class="text-gray-600">{{ $pesanan->telepon_penerima }}</p>
                <p class="text-gray-600">{{ $pesanan->alamat_pengiriman }}, {{ $pesanan->kota_pengiriman }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-xs font-semibold text-gray-400 uppercase">Status &amp; Pembayaran</p>
                <p class="mt-1">Status Pesanan: <strong>{{ $pesanan->labelStatus() }}</strong></p>
                <p>Metode: <strong>{{ $pesanan->pembayaran?->labelMetode() }}</strong></p>
                <p>Pembayaran: <strong>{{ $pesanan->pembayaran?->labelStatus() }}</strong></p>
            </div>
        </div>

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-b-2 border-[#0F3325] text-left text-xs uppercase text-gray-500">
                    <th class="py-2">Produk</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Harga Satuan</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($pesanan->detailPesanan as $item)
                    <tr>
                        <td class="py-3">
                            <p class="font-semibold">{{ $item->nama_produk_snapshot }}</p>
                            @if ($item->catatan_item)
                                <p class="text-xs text-gray-500">Catatan: {{ $item->catatan_item }}</p>
                            @endif
                        </td>
                        <td class="py-3 text-center">{{ $item->jumlah }}</td>
                        <td class="py-3 text-right">{{ \App\Support\Format::rupiah($item->harga_satuan) }}</td>
                        <td class="py-3 text-right font-semibold">{{ \App\Support\Format::rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-gray-200 pt-4 space-y-1 text-sm max-w-xs ml-auto">
            <div class="flex justify-between">
                <span class="text-gray-600">Subtotal</span>
                <span>{{ \App\Support\Format::rupiah($pesanan->subtotal) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Ongkos Kirim</span>
                <span>{{ $pesanan->ongkir === 0 ? 'Gratis' : \App\Support\Format::rupiah($pesanan->ongkir) }}</span>
            </div>
            <div class="flex justify-between text-base font-bold text-[#0F3325] border-t border-gray-200 pt-2">
                <span>Total Bayar</span>
                <span>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</span>
            </div>
        </div>

        <div class="text-center text-xs text-gray-400 pt-6 border-t border-gray-100">
            Terima kasih telah mempercayakan hadiah momen spesial Anda kepada by.kaylaaa E.Craft Makassar.
        </div>
    </div>
</body>
</html>
