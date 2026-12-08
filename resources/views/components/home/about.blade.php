@php
    $pillars = [
        [
            'title' => 'Strategy Rooted in Commercial Goals',
            'description' => 'Every campaign, flow, and audience segment is designed around measurable pipeline, retention, and customer lifetime value rather than vanity metrics.',
        ],
        [
            'title' => 'Technical Rigor Meets Creative Clarity',
            'description' => 'We pair DNS-level deliverability and CRM architecture with clean, persuasive messaging that reflects your brand voice across regions.',
        ],
        [
            'title' => 'Built for Cross-Border Collaboration',
            'description' => 'Our workflows are structured for international teams, providing predictable communication, clear documentation, and reliable execution.',
        ],
    ];
@endphp

<section id="about" class="scroll-mt-20 bg-white pb-16 pt-14 sm:pb-20 sm:pt-16 lg:pb-24 lg:pt-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-start gap-12 lg:grid-cols-12 lg:gap-16" data-reveal>
            {{-- Left Narrative --}}
            <div class="lg:col-span-5">
                <x-section-heading
                    align="left"
                    eyebrow="About WeMailers"
                    title="A Focused Digital Marketing Partner for Growing Global Brands"
                    description="WeMailers Pvt. Ltd. helps international businesses turn owned channels and lifecycle marketing into a dependable growth engine."
                />

                <p class="mt-5 max-w-prose text-base leading-[1.7] text-slate-600">
                    Instead of fragmented campaigns or generic templates, we build cohesive marketing systems—combining audience research, technical infrastructure, and conversion-focused creative.
                </p>

                <div class="mt-7">
                    <a
                        href="#process"
                        class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-primary transition-colors hover:text-brand-primary-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
                    >
                        See how we work
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Right Pillars --}}
            <div class="grid gap-5 lg:col-span-7">
                @foreach ($pillars as $pillar)
                    <div class="rounded-2xl border border-surface-border bg-surface-light/60 p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/30 hover:bg-white hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                        <div class="flex items-start gap-4">
                            <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-teal/15 text-brand-teal-dark">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-display text-lg font-bold text-brand-navy">{{ $pillar['title'] }}</h3>
                                <p class="mt-2 text-[15px] leading-[1.65] text-slate-600">{{ $pillar['description'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
