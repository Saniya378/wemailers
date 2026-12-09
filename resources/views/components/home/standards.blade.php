@php
    $audiences = [
        [
            'title' => 'B2B & SaaS Teams',
            'description' => 'Lead nurturing, onboarding sequences, and multi-touch outbound-to-lifecycle alignment.',
        ],
        [
            'title' => 'D2C & Ecommerce Brands',
            'description' => 'Retention campaigns, cart recovery, post-purchase flows, and seasonal revenue calendars.',
        ],
        [
            'title' => 'International Growth Companies',
            'description' => 'Time-zone aware sending, clean international English copy, and cross-border execution.',
        ],
    ];

    $standards = [
        'SPF, DKIM & DMARC Authentication Alignment',
        'GDPR & CAN-SPAM Consent-First Practices',
        'Mobile-First Responsive HTML Email QA',
        'ESP & CRM Segmentation Hygiene',
        'Structured A/B Testing & Clear Reporting',
        'Dedicated Cross-Channel Alignment',
    ];
@endphp

<section class="border-t border-surface-border bg-surface-light py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">
            {{-- Left: Visual + Who We Serve --}}
            <div class="reveal lg:col-span-6">
                <div class="rounded-2xl border border-surface-border bg-white p-2.5 shadow-sm">
                    <div class="overflow-hidden rounded-xl">
                        <img
                            src="{{ asset('images/services-strategy.jpg') }}"
                            alt="Marketing team reviewing campaign analytics and technical standards"
                            class="aspect-[16/10] w-full object-cover object-center"
                            loading="lazy"
                        >
                    </div>
                </div>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach ($audiences as $item)
                        <div class="rounded-xl border border-surface-border bg-white p-4">
                            <h3 class="font-display text-sm font-bold text-brand-navy">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Technical & Compliance Standards (Light Card) --}}
            <div class="reveal lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                    Who We Serve &amp; Standards
                </span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                    Built for global B2B and D2C teams.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-slate-600">
                    Every program runs on verified sender authentication, clean data, and compliance-first execution.
                </p>

                <ul class="mt-7 grid gap-3 sm:grid-cols-2">
                    @foreach ($standards as $standard)
                        <li class="flex items-center gap-3 rounded-xl border border-surface-border bg-white px-4 py-3.5 text-sm font-medium text-brand-navy shadow-2xs">
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-teal/15 text-brand-teal-dark" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span>{{ $standard }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

