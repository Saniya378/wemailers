@php
    $steps = [
        [
            'step' => '01',
            'title' => 'Discovery & Audit',
            'description' => 'We review your current ESP setup, domain health, audience segments, and conversion goals to identify immediate opportunities.',
        ],
        [
            'step' => '02',
            'title' => 'Strategy & Roadmap',
            'description' => 'We map out a prioritized plan covering deliverability fixes, core lifecycle flows, and ongoing campaign themes.',
        ],
        [
            'step' => '03',
            'title' => 'Build, QA & Launch',
            'description' => 'Our team writes, designs, and tests responsive templates and automation logic across email clients before going live.',
        ],
        [
            'step' => '04',
            'title' => 'Test, Refine & Scale',
            'description' => 'We monitor engagement, run structured A/B experiments, and continuously refine targeting and messaging.',
        ],
    ];
@endphp

<section id="process" class="scroll-mt-20 bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Our Process"
            title="How We Work With Your Team"
            description="A transparent, four-stage workflow designed to move from audit to measurable execution without friction."
            data-reveal
        />

        <div class="relative mt-12 grid gap-6 sm:mt-14 md:grid-cols-2 lg:grid-cols-4" data-reveal>
            {{-- Subtle horizontal connector line on desktop --}}
            <div class="pointer-events-none absolute left-10 right-10 top-11 hidden h-px bg-surface-border lg:block" aria-hidden="true"></div>

            @foreach ($steps as $item)
                <div class="relative rounded-2xl border border-surface-border bg-surface-light/50 p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/35 hover:bg-white hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    <div class="flex items-center justify-between">
                        <span class="relative z-10 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-primary font-display text-sm font-extrabold text-white shadow-xs">
                            {{ $item['step'] }}
                        </span>
                        <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                    </div>

                    <h3 class="mt-5 font-display text-lg font-bold text-brand-navy">
                        {{ $item['title'] }}
                    </h3>

                    <p class="mt-2.5 text-[15px] leading-[1.65] text-slate-600">
                        {{ $item['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
