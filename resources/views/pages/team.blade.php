@extends('layouts.app')

@section('title', 'Our Team — WeMailers Pvt. Ltd.')
@section('meta_description', 'Meet the people behind WeMailers Pvt. Ltd. — our collaborative approach across email strategy, deliverability engineering, and lifecycle marketing.')

@php
    $collaborationPillars = [
        [
            'title' => 'Cross-Functional Alignment',
            'description' => 'Strategists, deliverability specialists, and creative contributors work as one unit so messaging and technical setup stay aligned.',
        ],
        [
            'title' => 'Accountability Across Time Zones',
            'description' => 'Clear documentation, structured QA checklists, and dependable communication keep international client programs moving smoothly.',
        ],
        [
            'title' => 'Craft & Continuous Learning',
            'description' => 'Email standards, inbox algorithms, and CRM platforms evolve continuously; our team stays disciplined on testing and technical hygiene.',
        ],
    ];
@endphp

@section('content')
    {{-- Hero Section with Team Collaboration Workflow Illustration --}}
    <x-page-hero
        eyebrow="Our Team"
        title="Meet the People Behind WeMailers"
        description="Effective email and lifecycle marketing requires more than tools—it takes specialists who understand strategy, technical deliverability, and clear communication."
    >
        <a
            href="{{ route('contact') }}"
            class="inline-flex items-center justify-center rounded-xl bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            Work With Our Team
        </a>
        <a
            href="{{ route('about') }}"
            class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:border-brand-primary/40 hover:bg-surface-light"
        >
            About WeMailers
        </a>

        <x-slot:aside>
            <div class="hidden overflow-hidden rounded-2xl border border-surface-border bg-white shadow-xl shadow-brand-navy/8 ring-1 ring-brand-navy/5 md:block" aria-hidden="true">
                {{-- Panel Header --}}
                <div class="flex items-center justify-between border-b border-surface-border bg-surface-light/80 px-5 py-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span class="ml-2 text-xs font-semibold text-brand-navy">Cross-Functional Delivery Model</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-teal/12 px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-teal"></span>
                        Aligned Workflow
                    </span>
                </div>

                {{-- Practice Swimlanes --}}
                <div class="space-y-3 p-5 sm:p-6">
                    <div class="flex items-center justify-between rounded-xl border border-brand-primary/20 bg-brand-primary/[0.04] p-3.5">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-primary font-display text-xs font-extrabold text-white">
                                SG
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-brand-navy">Strategy &amp; Growth</p>
                                <p class="text-xs text-slate-600">Campaign planning, segmentation &amp; commercial goals</p>
                            </div>
                        </div>
                        <span class="rounded-md bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-primary shadow-2xs">
                            Stage 01
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-surface-border bg-surface-light/70 p-3.5">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-teal font-display text-xs font-extrabold text-white">
                                DC
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-brand-navy">Deliverability &amp; CRM</p>
                                <p class="text-xs text-slate-600">Authentication, ESP setup &amp; lifecycle automation QA</p>
                            </div>
                        </div>
                        <span class="rounded-md bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark shadow-2xs">
                            Stage 02
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-surface-border bg-surface-light/70 p-3.5">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy font-display text-xs font-extrabold text-white">
                                CA
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-brand-navy">Creative &amp; Analytics</p>
                                <p class="text-xs text-slate-600">Conversion copy, responsive design &amp; A/B testing</p>
                            </div>
                        </div>
                        <span class="rounded-md bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-navy shadow-2xs">
                            Stage 03
                        </span>
                    </div>

                    {{-- Unified Output Footer --}}
                    <div class="flex items-center justify-between rounded-xl bg-brand-navy px-4 py-3 text-white">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal">Shared Ownership</p>
                            <p class="font-display text-sm font-bold">Unified Client Execution</p>
                        </div>
                        <span class="rounded-md bg-white/10 px-2.5 py-1 text-[11px] font-medium text-slate-200">
                            International Scope
                        </span>
                    </div>
                </div>
            </div>
        </x-slot:aside>
    </x-page-hero>

    {{-- Our Team Introduction --}}
    <section class="bg-white pb-14 pt-12 sm:pb-16 sm:pt-14 lg:pb-20 lg:pt-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12" data-reveal>
                <div class="lg:col-span-5">
                    <x-section-heading
                        align="left"
                        eyebrow="How We Collaborate"
                        title="A Collaborative Team Built Around Client Outcomes"
                        description="At WeMailers Pvt. Ltd., we structure our work around shared ownership between strategy, engineering, and creative."
                    />
                    <p class="mt-5 max-w-prose text-base leading-[1.7] text-slate-600">
                        Rather than working in disconnected silos, our specialists collaborate from discovery through ongoing optimization—ensuring every campaign is technically sound and commercially relevant.
                    </p>
                </div>

                <div class="grid gap-4 lg:col-span-7">
                    @foreach ($collaborationPillars as $pillar)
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

    {{-- Team Members Grid (Reused Component) --}}
    <x-home.team
        eyebrow="Leadership & Specialists"
        title="Our Core Practice Teams"
        description="Explore the specialized disciplines behind our client programs. Individual member profiles can be added seamlessly as they are published."
        bgClass="bg-surface-light"
    />

    {{-- Join Our Team Section --}}
    <section class="bg-white py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="flex flex-col items-start justify-between gap-8 rounded-3xl border border-surface-border bg-surface-light/70 p-8 sm:p-10 lg:flex-row lg:items-center lg:p-12">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-teal-dark">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                        Join Our Team
                    </span>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">
                        Interested in Collaborating With WeMailers?
                    </h2>
                    <p class="mt-3 text-base leading-[1.7] text-slate-600">
                        We value thoughtful email strategists, CRM automation builders, deliverability specialists, and digital copywriters. If you would like to introduce yourself for future opportunities, reach out through our contact page.
                    </p>
                </div>

                <div class="shrink-0">
                    <a
                        href="{{ route('contact', ['service' => 'General Inquiry']) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-navy px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
                    >
                        Get in Touch
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Final Contact CTA --}}
    <x-home.cta />
@endsection
