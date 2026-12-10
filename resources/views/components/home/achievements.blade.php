@php
    $stats = [
        [
            'value' => '500+',
            'label' => 'Projects Completed',
        ],
        [
            'value' => '12',
            'label' => 'Team Professionals',
        ],
        [
            'value' => '2021',
            'label' => 'Year Established',
        ],
        [
            'value' => 'Global',
            'label' => 'Client Reach',
        ],
    ];
@endphp

<section id="achievements" class="scroll-mt-20 border-t border-surface-border bg-surface-light py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/70 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Our Achievements
            </span>
            <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                Our Journey in Numbers
            </h2>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $index => $stat)
                @php $isGold = $index % 2 === 1; @endphp
                <div @class([
                    'reveal rounded-2xl border border-surface-border border-t-3 bg-white p-7 text-center shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0',
                    'border-t-amber-400 hover:border-amber-300' => $isGold,
                    'border-t-brand-primary hover:border-brand-primary/40' => ! $isGold,
                ])>
                    <p @class([
                        'font-display text-4xl font-extrabold tracking-tight sm:text-5xl',
                        'text-amber-500' => $isGold,
                        'text-brand-primary' => ! $isGold,
                    ])>
                        {{ $stat['value'] }}
                    </p>
                    <p class="mt-2 text-sm font-semibold text-brand-navy">
                        {{ $stat['label'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
