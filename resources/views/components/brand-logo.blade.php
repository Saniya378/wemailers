@props([
    'variant' => 'dark',
    'size' => 'md',
])

@php
    $isLight = $variant === 'light';
    $iconBox = $size === 'lg' ? 'h-10 w-12' : 'h-8 w-10';
    $textSize = $size === 'lg' ? 'text-xl' : 'text-lg';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 select-none']) }}>
    {{-- Official WeMailers Tilted Cyan & Gold Envelope Mark --}}
    <svg
        class="{{ $iconBox }} shrink-0"
        viewBox="0 0 56 44"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        <g transform="rotate(-18 28 22)">
            {{-- Cyan Envelope Body (open top-right corner) --}}
            <path
                d="M28 9H13C10.2386 9 8 11.2386 8 14V30C8 32.7614 10.2386 35 13 35H43C45.7614 35 48 32.7614 48 30V21"
                stroke="#00BCEB"
                stroke-width="3.6"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            {{-- Golden Yellow Top-Right Corner Accent --}}
            <path
                d="M36 9H43C45.7614 9 48 11.2386 48 14V16"
                stroke="#F5C518"
                stroke-width="3.6"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            {{-- Cyan Side Flap Connectors --}}
            <path d="M10 33L20 22" stroke="#00BCEB" stroke-width="3.2" stroke-linecap="round" />
            <path d="M46 33L36 22" stroke="#00BCEB" stroke-width="3.2" stroke-linecap="round" />
            {{-- Golden Yellow Inner M Flap --}}
            <path
                d="M11 13L21.5 23.5L28 17.5L34.5 23.5L45 13"
                stroke="#F5C518"
                stroke-width="3.4"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </g>
    </svg>

    <span class="font-display {{ $textSize }} font-extrabold tracking-tight uppercase">
        <span class="text-[#00BCEB]">WE</span><span class="{{ $isLight ? 'text-[#FACC15]' : 'text-[#EAB308]' }}">MAILERS</span>
    </span>
</span>
