@extends('layouts.app')

@section('title', 'Page Not Found — WeMailers Pvt. Ltd.')
@section('meta_description', 'The requested page could not be found on WeMailers Pvt. Ltd.')

@section('content')
    <section class="bg-surface-light py-20 sm:py-28">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center rounded-full border border-brand-primary/20 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">
                404 &bull; Page Not Found
            </span>

            <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-brand-navy sm:text-5xl">
                We Could Not Find That Page
            </h1>

            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                The link may be outdated or the address may have been mistyped. Return to the homepage or explore our services below.
            </p>

            <div class="mt-8 flex flex-col justify-center gap-3.5 sm:flex-row">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-primary px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-primary-hover"
                >
                    Back to Homepage
                </a>
                <a
                    href="{{ route('contact') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-6 py-3.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-surface-light"
                >
                    Contact Us
                </a>
            </div>
        </div>
    </section>
@endsection
