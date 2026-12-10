@extends('layouts.app')

@section('title', 'Services — WeMailers Pvt. Ltd.')
@section('meta_description', 'Explore WeMailers Pvt. Ltd. services: Email Marketing, Email Automation, Social Media Marketing, SEO, and Paid Advertising.')

@php
    $services = \App\Models\ServiceItem::publicList();
@endphp

@section('content')
    {{-- Page Hero with Quick-Jump Service Pills --}}
    <x-page-hero
        eyebrow="Our Services"
        title="Digital Marketing Services Built for Measurable Growth"
        description="Explore our five core services below. Each service can be engaged individually or combined into a unified growth program."
    >
        <a
            href="{{ route('contact') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-navy motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Send an Inquiry</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    {{-- Quick Service Overview Bar --}}
    <div class="sticky top-18 z-30 border-y border-surface-border bg-white/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 py-3.5 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2" aria-label="Service sections">
                <span class="mr-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Jump to:</span>
                @foreach ($services as $service)
                    <a
                        href="#{{ $service['slug'] }}"
                        class="inline-flex items-center rounded-full border border-surface-border bg-surface-light/70 px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white"
                    >
                        <span>{{ $service['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- Clear, Structured Service Sections --}}
    <section class="bg-surface-light py-14 sm:py-20">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            @foreach ($services as $service)
                <article
                    id="{{ $service['slug'] }}"
                    class="scroll-mt-36 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs transition-shadow duration-200 hover:shadow-md sm:p-8 lg:p-10"
                >
                    <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                        {{-- Left Summary Column --}}
                        <div class="lg:col-span-5">
                            <span class="inline-flex items-center rounded-full border border-brand-primary/20 bg-brand-primary/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-brand-primary">
                                {{ $service['tag'] }}
                            </span>

                            <h2 class="mt-4 font-display text-2xl font-extrabold text-brand-navy sm:text-3xl">
                                {{ $service['title'] }}
                            </h2>

                            <p class="mt-3 text-base leading-[1.7] text-slate-600">
                                {{ $service['description'] }}
                            </p>

                            <div class="mt-6">
                                <a
                                    href="{{ route('contact', ['service' => $service['title']]) }}"
                                    class="group inline-flex items-center gap-2 rounded-full bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition-all duration-200 hover:bg-brand-primary"
                                >
                                    Inquire About {{ $service['title'] }}
                                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Right Scope & Benefits Columns --}}
                        <div class="space-y-6 lg:col-span-7">
                            <div class="overflow-hidden rounded-xl border border-surface-border bg-surface-light">
                                <img
                                    src="{{ $service['image'] }}"
                                    alt="{{ $service['image_alt'] }}"
                                    class="aspect-[16/8] w-full object-cover object-center"
                                    loading="lazy"
                                >
                            </div>

                            <div class="grid gap-6 rounded-xl border border-surface-border bg-surface-light/60 p-6 sm:grid-cols-2">
                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-brand-navy">
                                    What It Includes
                                </h3>
                                <ul class="mt-3.5 space-y-2.5 text-sm leading-relaxed text-slate-600">
                                    @foreach ($service['includes'] as $item)
                                        <li class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-primary" aria-hidden="true"></span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-brand-teal-dark">
                                    Key Benefits
                                </h3>
                                <ul class="mt-3.5 space-y-2.5 text-sm leading-relaxed text-slate-600">
                                    @foreach ($service['benefits'] as $benefit)
                                        <li class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                            <span>{{ $benefit }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-home.cta />
@endsection
