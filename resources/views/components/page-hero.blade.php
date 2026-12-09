@props([
    'eyebrow',
    'title',
    'description',
])

<section class="border-b border-surface-border bg-white pb-12 pt-14 sm:pb-16 sm:pt-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @isset($aside)
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-primary">
                        {{ $eyebrow }}
                    </p>

                    <h1 class="mt-4 font-display text-4xl font-extrabold tracking-[-0.03em] text-brand-navy sm:text-5xl lg:leading-[1.06]">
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

                <div class="lg:col-span-5">
                    {{ $aside }}
                </div>
            </div>
        @else
            <div class="max-w-3xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-primary">
                    {{ $eyebrow }}
                </p>

                <h1 class="mt-4 font-display text-4xl font-extrabold tracking-[-0.03em] text-brand-navy sm:text-5xl lg:leading-[1.06]">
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
