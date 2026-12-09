@php
    $stages = [
        [
            'title' => 'Audit & Architecture',
            'description' => 'We inspect your ESP, CRM, domain authentication, and list health to surface quick wins and structural gaps.',
            'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        ],
        [
            'title' => 'Strategy & Creative',
            'description' => 'Clear campaign calendars, segmentation logic, and conversion-focused copywriting tailored to your buyers.',
            'icon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z',
        ],
        [
            'title' => 'Deliverability & QA',
            'description' => 'SPF, DKIM, and DMARC verification alongside cross-client rendering checks and automation branch testing.',
            'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        ],
        [
            'title' => 'Optimize & Scale',
            'description' => 'Structured A/B testing on subject lines, send timing, and creative to compound engagement over time.',
            'icon' => 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941',
        ],
    ];
@endphp

<section id="process" class="scroll-mt-20 border-t border-surface-border bg-surface-light py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                How We Work
            </span>
            <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                Four clear stages from audit to scale.
            </h2>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stages as $stage)
                <div class="reveal group rounded-2xl border border-surface-border bg-white p-6 shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-brand-primary/35 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary transition-colors group-hover:bg-brand-primary group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stage['icon'] }}" />
                        </svg>
                    </span>
                    <h3 class="mt-5 font-display text-lg font-bold text-brand-navy">
                        {{ $stage['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ $stage['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
