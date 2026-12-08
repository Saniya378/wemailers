@props([
    'eyebrow',
    'title',
    'description',
])

<section class="relative overflow-hidden bg-gradient-to-b from-surface-light via-white to-white pb-12 pt-14 sm:pb-16 sm:pt-20">
    <div class="pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-brand-primary/8 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-0 left-0 h-64 w-64 rounded-full bg-brand-teal/8 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @isset($aside)
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-primary shadow-xs">
                        <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                        {{ $eyebrow }}
                    </span>

                    <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-brand-navy sm:text-5xl">
                        {{ $title }}
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-[1.7] text-slate-600 sm:text-lg">
                        {{ $description }}
                    </p>

                    @if ($slot->isNotEmpty())
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            {{ $slot }}
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-6">
                    {{ $aside }}
                </div>
            </div>
        @else
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-primary shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </span>

                <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-brand-navy sm:text-5xl">
                    {{ $title }}
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-[1.7] text-slate-600 sm:text-lg">
                    {{ $description }}
                </p>

                @if ($slot->isNotEmpty())
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        {{ $slot }}
                    </div>
                @endif
            </div>
        @endisset
    </div>
</section>
