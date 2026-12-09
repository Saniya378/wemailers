@extends('layouts.app')

@section('title', 'Terms of Service — WeMailers Pvt. Ltd.')
@section('meta_description', 'Terms of Service governing use of the WeMailers Pvt. Ltd. corporate website (https://wemailers.com).')

@section('content')
    <x-page-hero
        eyebrow="Legal"
        title="Terms of Service"
        description="General terms governing access to and use of the WeMailers Pvt. Ltd. website."
    />

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-4xl space-y-10 px-4 text-base leading-[1.75] text-slate-600 sm:px-6 lg:px-8">
            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">1. Website Purpose</h2>
                <p class="mt-3">
                    This website provides general corporate information about the email marketing and digital marketing services offered by WeMailers Pvt. Ltd. Content on this website is informational and does not constitute a binding service agreement until a separate written agreement is executed.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">2. Intellectual Property</h2>
                <p class="mt-3">
                    All branding, copy, layouts, and visual assets published on https://wemailers.com are the property of WeMailers Pvt. Ltd. or used with permission, and may not be reproduced or redistributed without prior written consent.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">3. Acceptable Use</h2>
                <p class="mt-3">
                    You agree not to misuse our contact forms, attempt automated scraping or denial-of-service activity, or submit unlawful, misleading, or harmful content through this website.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">4. Questions</h2>
                <p class="mt-3">
                    If you have questions regarding these terms, please contact our team via the
                    <a href="{{ route('contact') }}" class="font-semibold text-brand-primary hover:text-brand-primary-hover">Contact Us</a> page.
                </p>
            </div>
        </div>
    </section>
@endsection
