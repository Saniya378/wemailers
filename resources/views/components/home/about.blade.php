@php
    $pillars = [
        [
            'title' => 'Deliverability-First Engineering',
            'description' => 'SPF, DKIM, DMARC alignment, domain health, and list hygiene treated as foundational—not an afterthought.',
        ],
        [
            'title' => 'Structured Lifecycle Systems',
            'description' => 'Replacing ad-hoc blasts with segmented campaigns, automated triggers, and measurable conversion tracking.',
        ],
        [
            'title' => 'Global Market Readiness',
            'description' => 'Asynchronous-friendly execution, time-zone aware sending, and compliance-conscious list practices for international brands.',
        ],
    ];
@endphp

<section id="about" class="scroll-mt-20 border-t border-surface-border bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="reveal lg:col-span-6">
                <div class="rounded-2xl border border-surface-border bg-surface-light p-2.5 shadow-sm">
                    <div class="overflow-hidden rounded-xl">
                        <img
                            src="{{ asset('images/about-collaboration.jpg') }}"
                            alt="Digital marketing strategists collaborating on campaign planning in a bright modern office"
                            class="aspect-[16/10] w-full object-cover object-center"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>

            <div class="reveal lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-primary/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                    About WeMailers
                </span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                    Strategy, setup, and creative under one roof.
                </h2>

                <dl class="mt-7 space-y-3.5">
                    @foreach ($pillars as $pillar)
                        <div class="rounded-xl border border-surface-border bg-surface-light/60 p-4 transition-colors hover:border-brand-teal/50 hover:bg-white">
                            <dt class="flex items-center gap-2.5 font-display text-sm font-bold text-brand-navy">
                                <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                {{ $pillar['title'] }}
                            </dt>
                            <dd class="mt-1 pl-4.5 text-sm leading-relaxed text-slate-600">{{ $pillar['description'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-7">
                    <a
                        href="{{ route('about') }}"
                        class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-primary"
                    >
                        <span class="underline decoration-surface-border underline-offset-4 group-hover:decoration-brand-primary">Read more about our agency</span>
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
