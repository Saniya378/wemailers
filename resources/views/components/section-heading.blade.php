@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'center',
])

@php
    $alignmentClasses = $align === 'left'
        ? 'text-left'
        : 'mx-auto text-center';
@endphp

<div {{ $attributes->merge(['class' => "max-w-3xl {$alignmentClasses}"]) }}>
    @if ($eyebrow)
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-primary">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
        {{ $title }}
    </h2>

    @if ($description)
        <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
            {{ $description }}
        </p>
    @endif
</div>
