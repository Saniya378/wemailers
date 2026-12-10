@php
    $reasons = [
        [
            'title' => 'Experienced Marketing Professionals',
            'description' => 'Work with specialists who understand modern digital marketing platforms, strategies, and technologies.',
        ],
        [
            'title' => 'Strategies Built Around Your Business',
            'description' => "We don't believe in one-size-fits-all marketing. Every strategy is designed around your audience, goals, and business needs.",
        ],
        [
            'title' => 'Technology-Driven Solutions',
            'description' => 'We use industry-leading marketing platforms and automation tools to create efficient and scalable marketing systems.',
        ],
        [
            'title' => 'A Partner Focused on Growth',
            'description' => 'We believe in long-term partnerships, transparent communication, and continuous improvement.',
        ],
        [
            'title' => 'Global Client Experience',
            'description' => 'We work with businesses across different industries and markets, delivering digital marketing solutions tailored to their needs.',
        ],
    ];
@endphp

<section id="why-choose-us" class="scroll-mt-20 border-t border-surface-border bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-primary/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                Why Businesses Choose WeMailers
            </span>
            <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                Your Goals. Our Expertise. Shared Success.
            </h2>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-6">
            @foreach ($reasons as $index => $reason)
                <div @class([
                    'reveal rounded-2xl border border-surface-border bg-surface-light/60 p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/35 hover:bg-white hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0',
                    'lg:col-span-2' => $index < 3,
                    'lg:col-span-3' => $index >= 3,
                    'sm:col-span-2 lg:col-span-3' => $loop->last,
                ])>
                    <span @class([
                        'inline-flex h-9 w-9 items-center justify-center rounded-xl',
                        'bg-amber-400/15 text-amber-600' => $index % 2 === 1,
                        'bg-brand-primary/10 text-brand-primary' => $index % 2 === 0,
                    ]) aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-brand-navy">
                        {{ $reason['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ $reason['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
