@extends('layouts.app')

@section('title', 'Privacy Policy — WeMailers Pvt. Ltd.')
@section('meta_description', 'Privacy Policy for WeMailers Pvt. Ltd. (https://wemailers.com) detailing how website inquiry information is collected, used, and protected.')

@section('content')
    <x-page-hero
        eyebrow="Legal"
        title="Privacy Policy"
        description="How WeMailers Pvt. Ltd. handles inquiry data submitted through https://wemailers.com."
    />

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-4xl space-y-10 px-4 text-base leading-[1.75] text-slate-600 sm:px-6 lg:px-8">
            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">1. Information We Collect</h2>
                <p class="mt-3">
                    When you submit an inquiry through our Contact Us form, we collect the information you voluntarily provide—specifically your name, work email address, optional company name, selected service interest, and message—along with basic request metadata (such as IP address) for security and spam prevention.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">2. How We Use Information</h2>
                <p class="mt-3">
                    We use submitted inquiry details solely to review your request, respond to your business questions, and evaluate potential service engagements. We do not sell or rent your contact information to third parties.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">3. Data Security &amp; Retention</h2>
                <p class="mt-3">
                    We apply reasonable technical and organizational safeguards to protect inquiry records from unauthorized access. Inquiry records are retained only as long as necessary to respond to your request or manage an active business relationship.
                </p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-extrabold text-brand-navy">4. Your Rights &amp; Contact</h2>
                <p class="mt-3">
                    You may request access to, correction of, or deletion of your inquiry data at any time by reaching out through our
                    <a href="{{ route('contact') }}" class="font-semibold text-brand-primary hover:text-brand-primary-hover">Contact Us</a> page.
                </p>
            </div>
        </div>
    </section>
@endsection
