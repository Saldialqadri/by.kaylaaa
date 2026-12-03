@props(['ikon' => 'gift', 'class' => 'w-7 h-7 text-[#0F3325]'])

@switch($ikon)
    @case('banknote')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <rect x="2" y="6" width="20" height="12" rx="2" />
            <circle cx="12" cy="12" r="2.5" />
            <path d="M6 12h.01M18 12h.01" stroke-linecap="round" />
        </svg>
        @break
    @case('candy')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path d="M9.5 7.5a3.5 3.5 0 0 1 7 7l-2 2a3.5 3.5 0 0 1-7-7l2-2Z" />
            <path d="m16.5 7.5 1-3.5 2 2 2 1-3.5 1M7.5 16.5l-1 3.5-2-2-2-1 3.5-1" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('graduation')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path d="M22 10v6M2 10l10-5 10 5-10 5-10-5Z" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('heart')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('cake')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
            <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
            <path d="M2 21h20M7 8v3M12 8v3M17 8v3" stroke-linecap="round" />
            <path d="M7 4h.01M12 4h.01M17 4h.01" stroke-linecap="round" stroke-width="2" />
        </svg>
        @break
    @case('flower')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="2.5" />
            <path d="M12 2a3 3 0 0 1 3 3c0 1.5-1.5 3-3 4.5C10.5 8 9 6.5 9 5a3 3 0 0 1 3-3ZM12 22a3 3 0 0 1-3-3c0-1.5 1.5-3 3-4.5 1.5 1.5 3 3 3 4.5a3 3 0 0 1-3 3ZM2 12a3 3 0 0 1 3-3c1.5 0 3 1.5 4.5 3C8 13.5 6.5 15 5 15a3 3 0 0 1-3-3ZM22 12a3 3 0 0 1-3 3c-1.5 0-3-1.5-4.5-3 1.5-1.5 3-3 4.5-3a3 3 0 0 1 3 3Z" />
        </svg>
        @break
    @case('basket')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path d="m5 11 4-7M19 11l-4-7M2 11h20M3.5 11l1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4M9 11l1 9M15 11l-1 9" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @default
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <rect x="3" y="8" width="18" height="4" rx="1" />
            <path d="M12 8v13M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
        </svg>
@endswitch
