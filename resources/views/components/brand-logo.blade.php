@props([
    'variant' => 'dark',
    'size' => 'md',
])

@php
    $isLight = $variant === 'light';
    $iconBox = $size === 'lg' ? 'h-10 w-10' : 'h-9 w-9';
    $textSize = $size === 'lg' ? 'text-xl' : 'text-lg';
    $gradientId = 'wm-logo-grad-' . ($isLight ? 'light' : 'dark') . '-' . $size;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg
        class="{{ $iconBox }} shrink-0"
        viewBox="0 0 40 40"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        <defs>
            <linearGradient id="{{ $gradientId }}" x1="2" y1="2" x2="38" y2="38" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#991B1B" />
                <stop offset="55%" stop-color="#B91C1C" />
                <stop offset="100%" stop-color="#DC2626" />
            </linearGradient>
        </defs>
        <rect x="2" y="2" width="36" height="36" rx="10" fill="url(#{{ $gradientId }})" />
        {{-- Envelope + Stylized Wing --}}
        <path
            d="M10.5 14.5C10.5 13.3954 11.3954 12.5 12.5 12.5H27.5C28.6046 12.5 29.5 13.3954 29.5 14.5V25.5C29.5 26.6046 28.6046 27.5 27.5 27.5H12.5C11.3954 27.5 10.5 26.6046 10.5 25.5V14.5Z"
            stroke="white"
            stroke-width="2"
            stroke-linejoin="round"
        />
        <path
            d="M11 14L20 21.25L29 14"
            stroke="white"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <circle cx="29.5" cy="11.5" r="3" fill="#FCA5A5" stroke="#111827" stroke-width="1.5" />
    </svg>

    <span class="font-display {{ $textSize }} font-extrabold tracking-tight {{ $isLight ? 'text-white' : 'text-brand-navy' }}">
        We<span class="{{ $isLight ? 'text-brand-teal' : 'text-brand-primary' }}">Mailers</span>
    </span>
</span>
