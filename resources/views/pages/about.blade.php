@extends('layouts.app')

@section('title', 'About Us — WeMailers Pvt. Ltd.')
@section('meta_description', 'Learn about WeMailers Pvt. Ltd., our mission, vision, core values, and digital marketing expertise serving international businesses.')

@php
    $coreValues = [
        [
            'title' => 'Commercial Clarity',
            'description' => 'We align every campaign and automation flow with clear business objectives rather than vanity metrics.',
        ],
        [
            'title' => 'Technical Rigor',
            'description' => 'Strong creative relies on sound infrastructure. We treat authentication, data hygiene, and QA as non-negotiable.',
        ],
        [
            'title' => 'Transparent Collaboration',
            'description' => 'International teams need dependable communication, documented workflows, and honest reporting.',
        ],
        [
            'title' => 'Continuous Improvement',
            'description' => 'We test hypotheses methodically and refine targeting, messaging, and cadence as markets evolve.',
        ],
    ];

    $expertiseAreas = [
        [
            'title' => 'Email Marketing & Retention Programs',
            'description' => 'Structured campaign calendars, segmentation frameworks, and lifecycle programs tailored to B2B and D2C audiences.',
        ],
        [
            'title' => 'Lifecycle & CRM Architecture',
            'description' => 'Automated onboarding, lead nurturing, and re-engagement journeys built around customer behavior and intent.',
        ],
        [
            'title' => 'Deliverability & Sender Reputation',
            'description' => 'SPF, DKIM, and DMARC alignment, domain warm-up planning, and ongoing inbox placement hygiene.',
        ],
        [
            'title' => 'Cross-Border Digital Execution',
            'description' => 'Time-zone aware scheduling, clear international English copywriting, and compliance-conscious list practices.',
        ],
    ];
@endphp

@section('content')
    {{-- Page Hero --}}
    <x-page-hero
        eyebrow="About WeMailers"
        title="Built to Help International Businesses Grow Through Owned Channels"
        description="WeMailers Pvt. Ltd. is a corporate digital marketing agency focused on email marketing, lifecycle automation, and sustainable customer retention."
    >
        <a
            href="{{ route('services') }}"
            class="inline-flex items-center justify-center rounded-xl bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            Explore Our Services
        </a>
        <a
            href="{{ route('contact') }}"
            class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:border-brand-primary/40 hover:bg-surface-light"
        >
            Contact Our Team
        </a>
    </x-page-hero>

    {{-- Company Introduction --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-12" data-reveal>
                <div class="lg:col-span-7">
                    <x-section-heading
                        align="left"
                        eyebrow="Who We Are"
                        title="Focused Execution Over Generic Volume"
                    />
                    <div class="mt-6 space-y-4 max-w-prose text-base leading-[1.7] text-slate-600">
                        <p>
                            Many growing companies treat email and lifecycle marketing as an afterthought—relying on ad-hoc blasts, disconnected tools, and unverified templates. WeMailers Pvt. Ltd. was established to bring structure, technical discipline, and strategic clarity to owned-channel marketing.
                        </p>
                        <p>
                            Working with international B2B and D2C organizations, we design and manage systems that connect audience insight, deliverability engineering, and conversion-focused messaging into a cohesive growth channel.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-surface-border bg-surface-light/70 p-7">
                        <p class="text-xs font-semibold uppercase tracking-widest text-brand-teal-dark">Company Profile</p>
                        <h3 class="mt-2 font-display text-xl font-bold text-brand-navy">WeMailers Pvt. Ltd.</h3>
                        <dl class="mt-6 space-y-4 border-t border-surface-border pt-5 text-sm">
                            <div>
                                <dt class="font-semibold text-brand-navy">Primary Focus</dt>
                                <dd class="mt-0.5 text-slate-600">Email Marketing, Lifecycle Automation &amp; Digital Growth</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-brand-navy">Clientele Scope</dt>
                                <dd class="mt-0.5 text-slate-600">International B2B &amp; D2C Businesses</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-brand-navy">Official Website</dt>
                                <dd class="mt-0.5 text-brand-primary">https://wemailers.com</dd>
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
            <div class="grid gap-6 md:grid-cols-2" data-reveal>
                <article class="rounded-2xl border border-surface-border bg-white p-8 shadow-xs">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </span>
                    <h2 class="mt-5 font-display text-2xl font-extrabold text-brand-navy">Our Mission</h2>
                    <p class="mt-3 text-base leading-[1.7] text-slate-600">
                        To equip international businesses with reliable, deliverability-first email and lifecycle marketing systems that strengthen customer relationships and drive measurable commercial growth.
                    </p>
                </article>

                <article class="rounded-2xl border border-surface-border bg-white p-8 shadow-xs">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-teal/15 text-brand-teal-dark">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <h2 class="mt-5 font-display text-2xl font-extrabold text-brand-navy">Our Vision</h2>
                    <p class="mt-3 text-base leading-[1.7] text-slate-600">
                        To be a trusted long-term partner for global companies seeking disciplined, transparent, and technically sound digital marketing execution across every stage of the customer lifecycle.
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
                data-reveal
            />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
                @foreach ($coreValues as $index => $value)
                    <div class="rounded-2xl border border-surface-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/35 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-primary/10 font-display text-sm font-extrabold text-brand-primary">
                            0{{ $index + 1 }}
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
                title="Where Strategy Meets Technical Execution"
                description="Core disciplines we combine to build dependable owned-channel growth."
                data-reveal
            />

            <div class="mt-12 grid gap-6 md:grid-cols-2" data-reveal>
                @foreach ($expertiseAreas as $area)
                    <div class="rounded-2xl border border-surface-border bg-white p-7 shadow-xs">
                        <div class="flex items-start gap-4">
                            <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-teal/15 text-brand-teal-dark">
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
