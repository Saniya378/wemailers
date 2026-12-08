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
        <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-primary">
            <span class="h-1.5 w-1.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-brand-navy sm:text-4xl">
        {{ $title }}
    </h2>

    @if ($description)
        <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
            {{ $description }}
        </p>
    @endif
</div>
