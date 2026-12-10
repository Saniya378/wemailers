@extends('layouts.app')

@section('title', 'About Us — WeMailers Pvt. Ltd.')
@section('meta_description', 'Learn about WeMailers Pvt. Ltd., our mission, vision, core values, and full-service digital marketing capabilities serving international businesses.')

@php
    $coreValues = [
        [
            'title' => 'Commercial Clarity',
            'description' => 'We align every strategy, campaign, and creative asset with measurable business objectives rather than vanity metrics.',
        ],
        [
            'title' => 'Technical & Creative Rigor',
            'description' => 'Effective digital growth combines strong messaging with reliable infrastructure, clean tracking, and disciplined QA.',
        ],
        [
            'title' => 'Transparent Collaboration',
            'description' => 'International teams need dependable communication, documented workflows, and honest performance reporting.',
        ],
        [
            'title' => 'Continuous Improvement',
            'description' => 'We test hypotheses methodically and refine channels, targeting, and messaging as markets and audiences evolve.',
        ],
    ];

    $expertiseAreas = [
        [
            'title' => 'Digital Growth & Paid Acquisition',
            'description' => 'Performance-focused paid advertising, audience targeting, and conversion-driven acquisition funnels across key digital channels.',
        ],
        [
            'title' => 'Search, Content & Social Presence',
            'description' => 'SEO foundations, strategic content marketing, and consistent social media execution that build brand authority and organic demand.',
        ],
        [
            'title' => 'Email Marketing & Lifecycle Automation',
            'description' => 'Segmented retention programs, CRM workflows, and deliverability-first messaging that turn leads into long-term customers.',
        ],
        [
            'title' => 'Cross-Border Agency Execution',
            'description' => 'Time-zone aware collaboration, international market fluency, and structured project delivery for global B2B and D2C teams.',
        ],
    ];
@endphp

@section('content')
    {{-- Page Hero --}}
    <x-page-hero
        eyebrow="About WeMailers"
        title="A Full-Service Digital Marketing Partner for Growing Businesses"
        description="WeMailers Pvt. Ltd. helps international B2B and D2C brands attract qualified audiences, convert demand, and build lasting customer relationships through structured strategy, creative execution, and measurable digital systems."
    >
        <a
            href="{{ route('services') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-navy motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Explore Our Services</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a
            href="{{ route('contact') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary hover:bg-brand-primary hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Contact Our Team</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    {{-- Company Introduction --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <x-section-heading
                        align="left"
                        eyebrow="Who We Are"
                        title="Structured Digital Marketing Built for Real Business Growth"
                    />
                    <div class="mt-6 max-w-prose space-y-4 text-base leading-[1.7] text-slate-600">
                        <p>
                            Many growing companies struggle with fragmented marketing—disconnected campaigns, inconsistent brand messaging, and agencies that focus on activity instead of outcomes. WeMailers Pvt. Ltd. was established to bring strategy, creative execution, and technical discipline together under one roof.
                        </p>
                        <p>
                            Working with international B2B and D2C organizations, our team connects audience acquisition, search visibility, social engagement, and lifecycle retention into a unified digital marketing system tailored to each client's stage of growth.
                        </p>
                        <p>
                            Rather than relying on short-term tactics, we partner closely with founders and marketing leaders to build repeatable workflows, clean analytics, and consistent brand experiences that compound in value over time.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-surface-border bg-surface-light/70 p-7">
                        <p class="text-xs font-semibold uppercase tracking-widest text-brand-primary">Company Profile</p>
                        <h3 class="mt-2 font-display text-xl font-bold text-brand-navy">WeMailers Pvt. Ltd.</h3>
                        <dl class="mt-6 space-y-4 border-t border-surface-border pt-5 text-sm">
                            <div>
                                <dt class="font-semibold text-brand-navy">Core Capabilities</dt>
                                <dd class="mt-0.5 text-slate-600">Digital Strategy, Lead Generation, Automation, SEO, Social &amp; Paid Media</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-brand-navy">Clientele Scope</dt>
                                <dd class="mt-0.5 text-slate-600">International B2B &amp; D2C Businesses</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-brand-navy">Operating Model</dt>
                                <dd class="mt-0.5 text-slate-600">Dedicated Strategy, Campaign Execution &amp; Transparent Reporting</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-brand-navy">Focus</dt>
                                <dd class="mt-0.5 text-slate-600">Full-Funnel Brand Visibility, Conversion &amp; Customer Retention</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission & Vision --}}
    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl border border-surface-border bg-white p-8">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </span>
                    <h2 class="mt-5 font-display text-2xl font-extrabold text-brand-navy">Our Mission</h2>
                    <p class="mt-3 text-base leading-[1.7] text-slate-600">
                        To equip international businesses with cohesive, performance-driven digital marketing systems that strengthen brand presence, attract the right customers, and deliver measurable commercial growth. We focus on clear communication, reliable execution, and practical strategies that teams can scale with confidence.
                    </p>
                </article>

                <article class="rounded-2xl border border-surface-border bg-white p-8">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <h2 class="mt-5 font-display text-2xl font-extrabold text-brand-navy">Our Vision</h2>
                    <p class="mt-3 text-base leading-[1.7] text-slate-600">
                        To be a trusted long-term growth partner for global companies seeking disciplined, transparent, and results-oriented digital marketing across every stage of the customer journey. Our goal is to set a dependable standard for cross-border agency collaboration and sustainable brand growth.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Our Core Values"
                title="Principles That Guide Every Engagement"
                description="How we plan, build, and collaborate with our clients across international markets."
            />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($coreValues as $value)
                    <div class="rounded-2xl border border-surface-border bg-white p-6">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-primary/10 text-brand-primary">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold text-brand-navy">{{ $value['title'] }}</h3>
                        <p class="mt-2.5 text-[15px] leading-[1.65] text-slate-600">{{ $value['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Our Expertise --}}
    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Our Expertise"
                title="Where Strategy Meets Full-Funnel Execution"
                description="Core digital disciplines we combine to help businesses scale sustainably."
            />

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($expertiseAreas as $area)
                    <div class="rounded-2xl border border-surface-border bg-white p-7">
                        <div class="flex items-start gap-4">
                            <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-primary/10 text-brand-primary">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-display text-lg font-bold text-brand-navy">{{ $area['title'] }}</h3>
                                <p class="mt-2 text-[15px] leading-[1.65] text-slate-600">{{ $area['description'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Reuse existing Meet Our Team component --}}
    <x-home.team />

    {{-- Strong CTA --}}
    <x-home.cta />
@endsection
