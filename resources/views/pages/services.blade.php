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
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Send an Inquiry</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    {{-- Quick Service Overview Bar --}}
    <div class="sticky top-18 z-30 border-y border-surface-border bg-white/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <nav class="flex flex-nowrap items-center gap-2 overflow-x-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden sm:flex-wrap" aria-label="Service sections">
                <span class="mr-2 shrink-0 text-xs font-semibold uppercase tracking-wider text-slate-500">Jump to:</span>
                @foreach ($services as $service)
                    <a
                        href="#{{ $service['slug'] }}"
                        class="inline-flex shrink-0 items-center rounded-full border border-surface-border bg-surface-light/70 px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white"
                    >
                        <span>{{ $service['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- Clear, Structured Service Sections --}}
    <section class="bg-surface-light py-10 sm:py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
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
                                    class="group inline-flex items-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white transition-all duration-200 hover:bg-black"
                                >
                                    <span>Inquire About {{ $service['title'] }}</span>
                                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Right Scope & Benefits Columns --}}
                        @php
                            $serviceImages = $service['images'] ?? [$service['image']];
                            $imageCount = count($serviceImages);
                        @endphp
                        <div class="space-y-6 lg:col-span-7">
                            <div
                                class="group/carousel relative overflow-hidden rounded-xl border border-surface-border bg-surface-light"
                                data-service-carousel
                            >
                                <div
                                    class="flex snap-x snap-mandatory overflow-x-auto scroll-smooth [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
                                    data-carousel-track
                                    tabindex="0"
                                    aria-label="{{ $service['title'] }} gallery"
                                >
                                    @foreach ($serviceImages as $index => $imgUrl)
                                        <div class="w-full shrink-0 snap-center">
                                            <img
                                                src="{{ $imgUrl }}"
                                                alt="{{ $service['image_alt'] }} ({{ $index + 1 }} of {{ $imageCount }})"
                                                class="aspect-[16/9] w-full object-cover object-center sm:aspect-[16/8]"
                                                loading="lazy"
                                            >
                                        </div>
                                    @endforeach
                                </div>

                                @if ($imageCount > 1)
                                    <button
                                        type="button"
                                        data-carousel-prev
                                        aria-label="Previous image"
                                        class="absolute left-3 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-brand-navy/70 text-white shadow-sm backdrop-blur-xs transition-all hover:bg-brand-primary focus-visible:outline-2 focus-visible:outline-white sm:opacity-0 sm:group-hover/carousel:opacity-100"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        data-carousel-next
                                        aria-label="Next image"
                                        class="absolute right-3 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-brand-navy/70 text-white shadow-sm backdrop-blur-xs transition-all hover:bg-brand-primary focus-visible:outline-2 focus-visible:outline-white sm:opacity-0 sm:group-hover/carousel:opacity-100"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </button>

                                    <div class="pointer-events-none absolute inset-x-0 bottom-3 flex items-center justify-center gap-1.5" data-carousel-dots>
                                        @foreach ($serviceImages as $index => $imgUrl)
                                            <button
                                                type="button"
                                                data-carousel-dot="{{ $index }}"
                                                aria-label="Go to image {{ $index + 1 }}"
                                                class="pointer-events-auto h-2 rounded-full transition-all {{ $index === 0 ? 'w-5 bg-white' : 'w-2 bg-white/55 hover:bg-white/85' }}"
                                            ></button>
                                        @endforeach
                                    </div>

                                    <span
                                        data-carousel-counter
                                        class="pointer-events-none absolute right-3 top-3 rounded-full bg-brand-navy/75 px-2.5 py-0.5 text-[11px] font-semibold text-white backdrop-blur-xs"
                                    >
                                        1 / {{ $imageCount }}
                                    </span>
                                @endif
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

    <script>
        document.querySelectorAll('[data-service-carousel]').forEach((carousel) => {
            const track = carousel.querySelector('[data-carousel-track]');
            const prevBtn = carousel.querySelector('[data-carousel-prev]');
            const nextBtn = carousel.querySelector('[data-carousel-next]');
            const dots = carousel.querySelectorAll('[data-carousel-dot]');
            const counter = carousel.querySelector('[data-carousel-counter]');
            if (!track || dots.length <= 1) return;

            const total = dots.length;
            let activeIndex = 0;

            const syncUI = (index) => {
                activeIndex = Math.max(0, Math.min(total - 1, index));
                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-5', i === activeIndex);
                    dot.classList.toggle('bg-white', i === activeIndex);
                    dot.classList.toggle('w-2', i !== activeIndex);
                    dot.classList.toggle('bg-white/55', i !== activeIndex);
                });
                if (counter) {
                    counter.textContent = `${activeIndex + 1} / ${total}`;
                }
            };

            const goTo = (index) => {
                const target = (index + total) % total;
                track.scrollTo({ left: target * track.clientWidth, behavior: 'smooth' });
                syncUI(target);
            };

            prevBtn?.addEventListener('click', () => { goTo(activeIndex - 1); resetAutoplay(); });
            nextBtn?.addEventListener('click', () => { goTo(activeIndex + 1); resetAutoplay(); });
            dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); resetAutoplay(); }));

            let scrollTimer;
            track.addEventListener('scroll', () => {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => {
                    if (track.clientWidth > 0) {
                        syncUI(Math.round(track.scrollLeft / track.clientWidth));
                    }
                }, 40);
            }, { passive: true });

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let autoplayId = null;

            const startAutoplay = () => {
                if (prefersReducedMotion || autoplayId !== null) return;
                autoplayId = setInterval(() => {
                    goTo(activeIndex + 1);
                }, 3500);
            };

            const stopAutoplay = () => {
                if (autoplayId !== null) {
                    clearInterval(autoplayId);
                    autoplayId = null;
                }
            };

            const resetAutoplay = () => {
                stopAutoplay();
                startAutoplay();
            };

            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', startAutoplay);
            carousel.addEventListener('focusin', stopAutoplay);
            carousel.addEventListener('focusout', startAutoplay);

            startAutoplay();
        });
    </script>
@endsection
