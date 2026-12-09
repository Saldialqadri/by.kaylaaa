@props(['pesanan', 'showChat' => true])

@php
    $status = $pesanan->status_pesanan;
    $stepIndex = match ($status) {
        'diproses' => 1,
        'dikirim' => 2,
        'selesai' => 3,
        default => 0,
    };

    $headline = match ($status) {
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Sedang Dirangkai & Diproses',
        'dikirim' => 'Sedang Diantar ke Tujuan',
        'selesai' => 'Pesanan Selesai',
        'dibatalkan' => 'Pesanan Dibatalkan',
        default => $pesanan->labelStatus(),
    };

    $localUpdated = $pesanan->updated_at->timezone('Asia/Makassar');

    $subtext = match ($status) {
        'menunggu_pembayaran' => 'Silakan selesaikan pembayaran agar pesanan segera dirangkai.',
        'diproses' => 'Buket Anda sedang dirangkai dan disiapkan oleh penjual.',
        'dikirim' => 'Pesanan Anda sedang dalam perjalanan menuju alamat tujuan.',
        'selesai' => 'Pesanan telah diterima dengan baik pada ' . $localUpdated->format('d M Y, H:i') . ' WITA.',
        'dibatalkan' => 'Pesanan ini telah dibatalkan pada ' . $localUpdated->format('d M Y, H:i') . ' WITA.',
        default => '',
    };

    $steps = [
        [
            'index' => 1,
            'label' => 'Dirangkai Dan Diproses',
            'time' => $stepIndex === 1
                ? $localUpdated->format('d M, H:i') . ' WITA'
                : ($stepIndex > 1 ? 'Selesai' : 'Menunggu'),
        ],
        [
            'index' => 2,
            'label' => 'Dalam Pengiriman',
            'time' => $stepIndex === 2
                ? $localUpdated->format('d M, H:i') . ' WITA'
                : ($stepIndex > 2 ? 'Selesai' : 'Menunggu'),
        ],
        [
            'index' => 3,
            'label' => 'Selesai',
            'time' => $stepIndex === 3
                ? $localUpdated->format('d M, H:i') . ' WITA'
                : 'Menunggu',
        ],
    ];
@endphp

<div class="bg-white rounded-3xl border border-[#ECE8DE] p-6 sm:p-7 space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#162920]">{{ $headline }}</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">{{ $subtext }}</p>
        </div>
        <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#E8EFEA] text-[#113B2A]">
            {{ $pesanan->labelStatus() }}
        </span>
    </div>

    @if ($status !== 'dibatalkan')
        <div class="pt-1 pb-1">
            {{-- Progress Track & Nodes --}}
            <div class="relative grid grid-cols-3 items-start">
                {{-- Background Track --}}
                <div class="absolute left-[16.66%] right-[16.66%] top-5 h-2.5 rounded-full bg-[#E8EFEA]"></div>
                {{-- Active Forest Green Track --}}
                @php
                    $barWidth = match ($stepIndex) {
                        1 => '0%',
                        2 => '33.33%',
                        3 => '66.66%',
                        default => '0%',
                    };
                @endphp
                <div class="absolute left-[16.66%] top-5 h-2.5 rounded-full bg-gradient-to-r from-[#113B2A] to-[#1D6346] transition-all duration-500" style="width: {{ $barWidth }};"></div>

                @foreach ($steps as $step)
                    @php
                        $isActive = $stepIndex >= $step['index'];
                        $isCurrent = $stepIndex === $step['index'];
                    @endphp
                    <div class="relative z-10 flex flex-col items-center text-center px-1">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center transition-all duration-300 {{ $isActive ? 'bg-[#113B2A] text-white ring-4 ring-[#E8EFEA] shadow-sm' : 'bg-white text-gray-400 border-2 border-[#D7E0DA]' }}" title="{{ $step['label'] }}">
                            @if ($step['index'] === 1)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                            @elseif ($step['index'] === 2)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                            @endif
                        </div>
                        <span class="mt-2.5 text-xs sm:text-sm font-semibold {{ $isActive ? 'text-[#113B2A]' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                        </span>
                        <span class="text-[11px] mt-0.5 {{ $isCurrent ? 'text-[#1D6346] font-semibold' : 'text-gray-400' }}">
                            {{ $step['time'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($status === 'selesai')
            <div class="rounded-2xl bg-[#E8F3EC] border border-[#113B2A]/15 px-4 py-3 text-xs sm:text-sm text-[#113B2A] font-medium">
                Pesanan telah selesai. Terima kasih telah berbelanja di by.kaylaaa E.Craft!
            </div>
        @endif
    @endif

    @if ($showChat)
        <div class="pt-2 border-t border-[#F0ECE1] flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs text-gray-500">Butuh bantuan terkait pesanan ini?</span>
            <a href="https://wa.me/6281354774836?text={{ urlencode('Halo by.kaylaaa E.Craft, saya ingin menanyakan pesanan ' . $pesanan->kode_pesanan) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#E8F3EC] hover:bg-[#D5E9DC] text-[#113B2A] text-xs font-semibold transition">
                <svg class="w-4 h-4 text-[#168A45]" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.8 14.12c-.25.7-1.44 1.34-2 1.42-.51.08-1.15.11-1.86-.12-.43-.14-.98-.32-1.69-.63-2.98-1.29-4.93-4.3-5.08-4.5-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.84 2.07.91 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.18 1.45Z"/></svg>
                <span>Chat dengan Penjual</span>
            </a>
        </div>
    @endif
</div>
