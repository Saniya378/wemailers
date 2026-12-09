@php
    $services = \App\Models\ServiceItem::publicList();
@endphp

<section id="services" class="scroll-mt-20 bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-primary/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                    Our Services
                </span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                    Full-spectrum digital marketing for modern growth.
                </h2>
            </div>

            <a
                href="{{ route('services') }}"
                class="group inline-flex shrink-0 items-center gap-2 rounded-xl border border-surface-border bg-white px-5 py-2.5 text-sm font-semibold text-brand-navy shadow-2xs transition-all duration-200 hover:border-brand-primary hover:bg-brand-primary hover:text-white"
            >
                <span>Explore full scope</span>
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <a
                    href="{{ $service['href'] }}"
                    class="reveal group flex flex-col overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-brand-primary/35 hover:shadow-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                >
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-surface-light">
                        <img
                            src="{{ $service['image'] }}"
                            alt="{{ $service['image_alt'] }}"
                            class="h-full w-full object-cover object-center transition-transform duration-500 group-hover:scale-[1.04]"
                            loading="lazy"
                        >
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-dark">
                                {{ $service['tag'] }}
                            </p>
                            <h3 class="mt-1.5 font-display text-xl font-bold text-brand-navy transition-colors group-hover:text-brand-primary">
                                {{ $service['title'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                {{ $service['short_description'] ?? $service['description'] }}
                            </p>
                        </div>

                        <div class="mt-5 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-navy transition-colors group-hover:text-brand-primary">
                            <span>View scope</span>
                            <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
