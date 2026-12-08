@extends('layouts.app')

@section('title', 'Services — WeMailers Pvt. Ltd.')
@section('meta_description', 'Explore WeMailers Pvt. Ltd. services: Email Marketing Strategy, Lifecycle & CRM Automation, Deliverability & Infrastructure, Audience Segmentation, Conversion Copy, and Analytics.')

@php
    $services = [
        [
            'title' => 'Email Marketing Strategy',
            'tag' => 'Campaigns',
            'description' => 'Structured campaign calendars, promotional planning, and messaging frameworks aligned with your product launches, sales cycles, and international markets.',
            'includes' => [
                'Quarterly and monthly campaign roadmaps',
                'Promotional and editorial messaging frameworks',
                'Send-frequency and regional timing planning',
                'Alignment with product and sales milestones',
            ],
            'benefits' => [
                'Consistent communication cadence across markets',
                'Reduced reliance on last-minute, ad-hoc sends',
                'Clearer coordination between marketing and revenue teams',
            ],
        ],
        [
            'title' => 'Lifecycle & CRM Automation',
            'tag' => 'Automation',
            'description' => 'Event-driven welcome, onboarding, lead nurturing, cart recovery, and win-back workflows built inside your ESP or CRM to engage contacts automatically.',
            'includes' => [
                'Customer journey mapping and trigger architecture',
                'Welcome, onboarding, and post-purchase sequences',
                'Re-engagement and sunsetting workflows',
                'Logic QA across entry conditions and delays',
            ],
            'benefits' => [
                'Timely, relevant follow-up without manual effort',
                'Stronger onboarding and early-stage engagement',
                'Scalable lifecycle coverage as subscriber volume grows',
            ],
        ],
        [
            'title' => 'Deliverability & Infrastructure',
            'tag' => 'Technical',
            'description' => 'Technical email infrastructure setup and ongoing reputation management so critical campaign and lifecycle messages reach the primary inbox.',
            'includes' => [
                'SPF, DKIM, and DMARC record configuration review',
                'Sending domain and IP warm-up planning',
                'List hygiene and bounce-handling practices',
                'Compliance-aware unsubscribe and preference setup',
            ],
            'benefits' => [
                'Healthier domain and sender reputation',
                'Fewer technical blocks and authentication errors',
                'Reliable foundation for scaling send volume',
            ],
        ],
        [
            'title' => 'Audience Segmentation',
            'tag' => 'Targeting',
            'description' => 'Behavioral, geographic, and lifecycle-stage segmentation designed to match message relevance to each subscriber group.',
            'includes' => [
                'Engagement-tier and recency segmentation',
                'Geographic and time-zone audience grouping',
                'Purchase-history and product-interest cohorts',
                'Suppression rules to protect list quality',
            ],
            'benefits' => [
                'Higher message relevance for international subscribers',
                'Lower unsubscribe and fatigue rates',
                'Focused messaging for high-intent segments',
            ],
        ],
        [
            'title' => 'Conversion Copy & Email Design',
            'tag' => 'Creative',
            'description' => 'Responsive, accessible email layouts and clear, persuasive copywriting crafted for readability across desktop and mobile email clients.',
            'includes' => [
                'Subject line, preview text, and body copywriting',
                'Modular, mobile-responsive email templates',
                'Clear visual hierarchy and accessible CTA placement',
                'Pre-send rendering checks across major clients',
            ],
            'benefits' => [
                'Cohesive brand presentation in every inbox',
                'Faster campaign production with reusable modules',
                'Clearer calls to action on mobile and desktop',
            ],
        ],
        [
            'title' => 'Analytics & Retention Optimization',
            'tag' => 'Analytics',
            'description' => 'Structured experimentation, cohort monitoring, and clear performance reporting to guide ongoing campaign and automation refinements.',
            'includes' => [
                'Structured A/B testing on subject lines, copy, and timing',
                'Campaign and flow performance tracking',
                'Deliverability and engagement trend reviews',
                'Actionable monthly optimization recommendations',
            ],
            'benefits' => [
                'Decisions grounded in observed campaign behavior',
                'Steady refinement of messaging and audience targeting',
                'Transparent visibility into program progress',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- Page Hero --}}
    <x-page-hero
        eyebrow="Our Services"
        title="Comprehensive Email & Lifecycle Marketing Services"
        description="Every service is built to help international businesses plan, automate, deliver, and refine owned-channel communication with technical precision."
    >
        <a
            href="{{ route('contact') }}"
            class="inline-flex items-center justify-center rounded-xl bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            Discuss Your Requirements
        </a>
    </x-page-hero>

    {{-- Detailed Services Breakdown --}}
    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-2" data-reveal>
                @foreach ($services as $service)
                    <article class="flex flex-col rounded-2xl border border-surface-border bg-white p-7 shadow-xs transition-all duration-200 hover:border-brand-primary/35 hover:shadow-md sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <span class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-brand-primary">
                                {{ $service['tag'] }}
                            </span>
                        </div>

                        <h2 class="mt-4 font-display text-2xl font-extrabold text-brand-navy">
                            {{ $service['title'] }}
                        </h2>

                        <p class="mt-3 text-[15px] leading-[1.65] text-slate-600">
                            {{ $service['description'] }}
                        </p>

                        <div class="mt-6 grid gap-6 border-t border-surface-border pt-6 sm:grid-cols-2">
                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-brand-navy">
                                    What It Includes
                                </h3>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    @foreach ($service['includes'] as $item)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-primary" aria-hidden="true"></span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-brand-teal-dark">
                                    Key Benefits
                                </h3>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    @foreach ($service['benefits'] as $benefit)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                            <span>{{ $benefit }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="mt-7 border-t border-surface-border pt-5">
                            <a
                                href="{{ route('contact', ['service' => $service['title']]) }}"
                                class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-primary transition-colors hover:text-brand-primary-hover"
                            >
                                Inquire about {{ $service['title'] }}
                                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-home.cta />
@endsection
