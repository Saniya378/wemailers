@php
    $reasons = [
        [
            'title' => 'Global Market Readiness',
            'description' => 'Campaigns structured for multi-region audiences, time-zone optimized send windows, and clear international English positioning.',
        ],
        [
            'title' => 'Deliverability-First Mindset',
            'description' => 'Great copy fails if it lands in spam. We treat authentication, domain health, and list hygiene as foundational to every program.',
        ],
        [
            'title' => 'Compliance-Aware Execution',
            'description' => 'Consent-based list practices, clean preference management, and alignment with GDPR and CAN-SPAM standards.',
        ],
        [
            'title' => 'Dedicated, Transparent Partnership',
            'description' => 'Direct collaboration with clear roadmaps, documented workflows, and honest reporting focused on real business outcomes.',
        ],
    ];
@endphp

<section class="relative overflow-hidden bg-brand-navy py-16 text-white sm:py-20 lg:py-24">
    {{-- Subtle ambient accents --}}
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-primary/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-brand-teal/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-teal">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                Why Choose WeMailers
            </p>
            <h2 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Built for Reliability, Clarity, and Scale
            </h2>
            <p class="mt-4 text-base leading-relaxed text-slate-300 sm:text-lg">
                We combine technical precision with strategic creative so your marketing team can scale with confidence.
            </p>
        </div>

        <div class="mt-12 grid gap-6 sm:mt-14 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
            @foreach ($reasons as $index => $reason)
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-6 backdrop-blur-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-teal/50 hover:bg-white/[0.08] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-teal/15 font-display text-sm font-extrabold text-brand-teal">
                        0{{ $index + 1 }}
                    </span>

                    <h3 class="mt-5 font-display text-lg font-bold text-white">
                        {{ $reason['title'] }}
                    </h3>

                    <p class="mt-2.5 text-[15px] leading-[1.65] text-slate-300">
                        {{ $reason['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
