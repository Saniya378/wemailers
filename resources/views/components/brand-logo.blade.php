@props([
    'variant' => 'dark',
    'size' => 'md',
])

@php
    $textColor = $variant === 'light' ? 'text-white' : 'text-brand-navy';
    $badgeBg = $variant === 'light'
        ? 'bg-brand-primary text-white shadow-sm shadow-brand-primary/30'
        : 'bg-brand-navy text-white shadow-sm shadow-brand-navy/15';
    $subText = $variant === 'light' ? 'text-brand-teal' : 'text-slate-500';

    $markSize = $size === 'lg' ? 'h-10 w-10 text-sm' : 'h-9 w-9 text-xs';
    $titleSize = $size === 'lg' ? 'text-xl' : 'text-lg';
@endphp

{{-- Replace the WM monogram below with the official WeMailers SVG/PNG logo asset when provided --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 align-middle']) }}>
    <span
        class="inline-flex shrink-0 items-center justify-center rounded-xl font-display font-extrabold tracking-tight {{ $markSize }} {{ $badgeBg }}"
        aria-hidden="true"
    >
        WM
    </span>
    <span class="flex flex-col justify-center leading-none">
        <span class="font-display font-extrabold tracking-tight {{ $titleSize }} {{ $textColor }}">
            WeMailers
        </span>
        <span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.18em] {{ $subText }}">
            Pvt. Ltd.
        </span>
    </span>
</span>
