@php
    $services = [
        [
            'title' => 'Email Marketing Strategy',
            'description' => 'Full-funnel campaign calendars, promotional planning, and messaging frameworks aligned with your product launches and seasonal demand.',
            'tag' => 'Campaigns',
            'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75',
        ],
        [
            'title' => 'Lifecycle & CRM Automation',
            'description' => 'Event-driven welcome, onboarding, cart recovery, and win-back workflows built inside your ESP or CRM to nurture leads automatically.',
            'tag' => 'Automation',
            'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
        ],
        [
            'title' => 'Deliverability & Infrastructure',
            'description' => 'Domain warm-up, SPF/DKIM/DMARC configuration, list hygiene, and sender reputation monitoring so critical messages land in the primary inbox.',
            'tag' => 'Technical',
            'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        ],
        [
            'title' => 'Audience Segmentation',
            'description' => 'Behavioral, geographic, and purchase-history segmentation to deliver relevant content across international markets and customer tiers.',
            'tag' => 'Targeting',
            'icon' => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
        ],
        [
            'title' => 'Conversion Copy & Email Design',
            'description' => 'Responsive, accessible email templates and persuasive copy crafted to drive clicks, replies, and qualified pipeline across devices.',
            'tag' => 'Creative',
            'icon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
        ],
        [
            'title' => 'Analytics & Retention Optimization',
            'description' => 'Continuous multivariate testing, attribution review, and actionable reporting to improve engagement and customer retention over time.',
            'tag' => 'Analytics',
            'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        ],
    ];
@endphp

<section id="services" class="scroll-mt-20 bg-surface-light py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Our Services"
            title="Full-Spectrum Email & Lifecycle Marketing"
            description="Structured services designed to help international B2B and D2C teams acquire, nurture, and retain customers with consistency."
            data-reveal
        />

        <div class="mt-12 grid gap-6 sm:mt-14 sm:grid-cols-2 lg:grid-cols-3" data-reveal>
            @foreach ($services as $service)
                <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-surface-border bg-white p-7 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-primary/40 hover:shadow-lg hover:shadow-brand-navy/5 motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary transition-all duration-200 group-hover:scale-105 group-hover:bg-brand-primary group-hover:text-white motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}" />
                            </svg>
                        </span>

                        <span class="rounded-full bg-surface-light px-3 py-1 text-xs font-semibold text-brand-teal-dark transition-colors duration-200 group-hover:bg-brand-teal/12">
                            {{ $service['tag'] }}
                        </span>
                    </div>

                    <h3 class="mt-6 font-display text-xl font-bold text-brand-navy transition-colors duration-200 group-hover:text-brand-primary">
                        {{ $service['title'] }}
                    </h3>

                    <p class="mt-3 flex-1 text-[15px] leading-[1.65] text-slate-600">
                        {{ $service['description'] }}
                    </p>

                    <div class="mt-6 h-0.5 w-8 rounded-full bg-brand-primary/20 transition-all duration-300 group-hover:w-full group-hover:bg-brand-primary motion-reduce:transition-none" aria-hidden="true"></div>
                </article>
            @endforeach
        </div>

        <div class="mt-12 text-center" data-reveal>
            <a
                href="{{ route('services') }}"
                class="group inline-flex items-center gap-2 rounded-xl border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/40 hover:text-brand-primary hover:shadow-sm motion-reduce:transition-none motion-reduce:hover:translate-y-0"
            >
                Explore Full Service Capabilities
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</section>
