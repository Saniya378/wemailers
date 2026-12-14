@extends('layouts.app')

@section('title', 'Our Team — WeMailers Pvt. Ltd.')
@section('meta_description', 'Meet the people behind WeMailers Pvt. Ltd. — specialists in lead generation, marketing automation, and email marketing.')

@section('content')
    {{-- Simple, Clean Hero Section --}}
    <x-page-hero
        eyebrow="Our Team"
        title="Meet the People Behind WeMailers"
        description="Our team combines hands-on expertise in lead generation, marketing automation, and email marketing to deliver dependable growth for international businesses."
    >
        <a
            href="{{ route('contact') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Work With Us</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a
            href="{{ route('services') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-black hover:bg-black hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Explore Services</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    {{-- Team Members Grid --}}
    <x-home.team
        eyebrow="Our Experts"
        title="Meet Our Expert Team Members"
        description="Dedicated specialists working together across strategy, automation, and campaign execution."
        bgClass="bg-white"
        :showPageLink="false"
    />

    {{-- Join Our Team Section --}}
    <section class="border-t border-surface-border/70 bg-surface-light py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 rounded-xl border border-surface-border bg-white p-8 sm:p-10 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-widest text-brand-teal-dark">
                        Join Our Team
                    </span>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">
                        Interested in Working With WeMailers?
                    </h2>
                    <p class="mt-2.5 text-base leading-relaxed text-slate-600">
                        We welcome inquiries from email marketers, automation specialists, and digital strategists. Reach out through our contact page to introduce yourself.
                    </p>
                </div>

                <a
                    href="{{ route('contact', ['service' => 'General Inquiry']) }}"
                    class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                >
                    Get in Touch
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Final Contact CTA --}}
    <x-home.cta />
@endsection
