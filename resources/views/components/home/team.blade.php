@props([
    'members' => null,
    'eyebrow' => 'Meet Our Team',
    'title' => 'The Specialists Behind Every Campaign',
    'description' => 'Our multidisciplinary team brings together email strategy, deliverability engineering, and conversion-focused creative for international clients.',
    'bgClass' => 'bg-surface-light',
])

@php
    // Pass a verified :members array into <x-home.team :members="..." /> when individual profiles are published.
    $defaultPractices = [
        [
            'name' => 'Strategy & Growth Practice',
            'designation' => 'Campaign Architecture & Retention',
            'bio' => 'Leads full-funnel email planning, audience segmentation, and commercial campaign roadmaps for international B2B and D2C brands.',
            'photo' => null,
            'linkedin_url' => null,
            'monogram' => 'SG',
        ],
        [
            'name' => 'Deliverability & CRM Engineering',
            'designation' => 'Infrastructure & Lifecycle Automation',
            'bio' => 'Oversees SPF, DKIM, and DMARC authentication, domain warm-up, ESP/CRM integrations, and event-driven automation workflows.',
            'photo' => null,
            'linkedin_url' => null,
            'monogram' => 'DC',
        ],
        [
            'name' => 'Creative & Analytics Practice',
            'designation' => 'Conversion Copy, Design & Testing',
            'bio' => 'Crafts responsive email templates, clear persuasive messaging, and structured A/B testing programs tied to retention outcomes.',
            'photo' => null,
            'linkedin_url' => null,
            'monogram' => 'CA',
        ],
    ];

    $teamMembers = $members ?? $defaultPractices;
@endphp

<section id="team" class="scroll-mt-20 {{ $bgClass }} py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :eyebrow="$eyebrow"
            :title="$title"
            :description="$description"
            data-reveal
        />

        <div class="mt-12 grid gap-6 sm:mt-14 sm:grid-cols-2 lg:grid-cols-3" data-reveal>
            @foreach ($teamMembers as $member)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-surface-border bg-white shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-primary/35 hover:shadow-lg hover:shadow-brand-navy/5 motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    @if (! empty($member['photo']))
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-light">
                            <img
                                src="{{ $member['photo'] }}"
                                alt="{{ $member['name'] }} — {{ $member['designation'] }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                loading="lazy"
                            >
                        </div>
                    @else
                        <div class="flex items-center justify-between border-b border-surface-border bg-gradient-to-r from-brand-navy/[0.03] via-brand-primary/[0.04] to-brand-teal/[0.05] px-6 py-5">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-navy font-display text-sm font-extrabold tracking-tight text-white shadow-xs transition-colors duration-200 group-hover:bg-brand-primary">
                                {{ $member['monogram'] ?? 'WM' }}
                            </span>
                            <span class="rounded-full bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-brand-teal-dark shadow-2xs">
                                Core Practice
                            </span>
                        </div>
                    @endif

                    {{-- Card Content --}}
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-lg font-bold text-brand-navy transition-colors duration-200 group-hover:text-brand-primary">
                                    {{ $member['name'] }}
                                </h3>
                                <p class="mt-1 text-sm font-semibold text-brand-teal-dark">
                                    {{ $member['designation'] }}
                                </p>
                            </div>

                            @if (! empty($member['linkedin_url']))
                                <a
                                    href="{{ $member['linkedin_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $member['name'] }} on LinkedIn"
                                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-surface-border bg-surface-light/70 text-brand-navy transition-colors hover:border-brand-primary/40 hover:bg-brand-primary hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
                                >
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <p class="mt-3 flex-1 text-[15px] leading-[1.65] text-slate-600">
                            {{ $member['bio'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10 text-center" data-reveal>
            <a
                href="{{ route('team') }}"
                class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-primary transition-colors hover:text-brand-primary-hover"
            >
                Learn more about how our team works
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</section>
