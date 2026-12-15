@extends('layouts.app')

@section('title', 'Contact Us — WeMailers Pvt. Ltd.')
@section('meta_description', 'Get in touch with WeMailers Pvt. Ltd. to discuss email marketing strategy, lifecycle automation, or deliverability consulting.')

@section('content')
    <x-page-hero
        eyebrow="Contact Us"
        title="Start a Conversation With Our Team"
        description="Share your goals, current email setup, or upcoming campaign priorities. We will review your inquiry and follow up with clear next steps."
    />

    <section class="bg-surface-light py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Left: Contact Form --}}
                <div class="lg:col-span-7">
                    <div class="rounded-xl border border-surface-border bg-white p-6 sm:p-8">
                        <h2 class="font-display text-2xl font-extrabold text-brand-navy">Send Us an Inquiry</h2>
                        <p class="mt-2 text-sm text-slate-600">
                            Fields marked with <span class="text-rose-600">*</span> are required.
                        </p>

                        @if (session('contact_success'))
                            <div
                                role="status"
                                class="mt-6 rounded-xl border border-brand-teal/40 bg-brand-teal/10 p-4 text-sm font-medium text-brand-navy"
                            >
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        @if (session('contact_error'))
                            <div
                                role="alert"
                                class="mt-6 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm font-medium text-rose-800"
                            >
                                {{ session('contact_error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div
                                role="alert"
                                class="mt-6 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-800"
                            >
                                <p class="font-semibold">Please review the highlighted fields below.</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                            @csrf

                            {{-- Honeypot field to deter automated spam submissions --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="company_fax_hp">Leave this field blank</label>
                                <input id="company_fax_hp" name="company_fax_hp" type="text" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-brand-navy">
                                        Full Name <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        required
                                        autocomplete="name"
                                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                        @error('name') aria-describedby="name-error" @enderror
                                        class="mt-2 block w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                        placeholder="Your full name"
                                    >
                                    @error('name')
                                        <p id="name-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-semibold text-brand-navy">
                                        Work Email <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                        @error('email') aria-describedby="email-error" @enderror
                                        class="mt-2 block w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                        placeholder="you@company.com"
                                    >
                                    @error('email')
                                        <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="company" class="block text-sm font-semibold text-brand-navy">
                                        Company
                                    </label>
                                    <input
                                        id="company"
                                        name="company"
                                        type="text"
                                        value="{{ old('company') }}"
                                        autocomplete="organization"
                                        aria-invalid="{{ $errors->has('company') ? 'true' : 'false' }}"
                                        @error('company') aria-describedby="company-error" @enderror
                                        class="mt-2 block w-full rounded-xl border {{ $errors->has('company') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                        placeholder="Company name (optional)"
                                    >
                                    @error('company')
                                        <p id="company-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="service_interest" class="block text-sm font-semibold text-brand-navy">
                                        Service Interest <span class="text-rose-600">*</span>
                                    </label>
                                    <select
                                        id="service_interest"
                                        name="service_interest"
                                        required
                                        aria-invalid="{{ $errors->has('service_interest') ? 'true' : 'false' }}"
                                        @error('service_interest') aria-describedby="service-error" @enderror
                                        class="mt-2 block w-full rounded-xl border {{ $errors->has('service_interest') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                    >
                                        <option value="" disabled @selected(old('service_interest', $selectedService) === '')>
                                            Select a service
                                        </option>
                                        @foreach ($serviceOptions as $option)
                                            <option value="{{ $option }}" @selected(old('service_interest', $selectedService) === $option)>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_interest')
                                        <p id="service-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-brand-navy">
                                    Phone / WhatsApp Number <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    required
                                    autocomplete="tel"
                                    aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                                    @error('phone') aria-describedby="phone-error" @enderror
                                    class="mt-2 block w-full rounded-xl border {{ $errors->has('phone') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                    placeholder="+92 300 000 0000"
                                >
                                @error('phone')
                                    <p id="phone-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-semibold text-brand-navy">
                                    Project Details <span class="text-rose-600">*</span>
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="5"
                                    required
                                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                    @error('message') aria-describedby="message-error" @enderror
                                    class="mt-2 block w-full rounded-xl border {{ $errors->has('message') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy shadow-2xs transition-colors focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                                    placeholder="Share your goals, current email platform, or timeline..."
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p id="message-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    class="group inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-primary px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black hover:shadow-md active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary sm:w-auto"
                                >
                                    <span>Submit Inquiry</span>
                                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Right: Verified Business Info & Project Inquiry CTA --}}
                <div class="space-y-6 lg:col-span-5">
                    <div class="rounded-xl border border-surface-border bg-white p-6 sm:p-8">
                        <h2 class="font-display text-xl font-extrabold text-brand-navy">Business Information</h2>
                        <dl class="mt-5 space-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Company</dt>
                                <dd class="mt-1 font-semibold text-brand-navy">WeMailers Pvt. Ltd.</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Service Scope</dt>
                                <dd class="mt-1 text-slate-600">International B2B &amp; D2C Digital Marketing</dd>
                            </div>
                            <div class="border-t border-surface-border pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Direct Inquiries</dt>
                                <dd class="mt-1 text-xs leading-relaxed text-slate-600">
                                    Submit your project details using the inquiry form and our team will respond with next steps.
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-brand-navy p-6 text-white sm:p-8">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal">
                            Project Inquiries
                        </p>
                        <h2 class="mt-3 font-display text-xl font-extrabold text-white">
                            Ready to Discuss Your Project?
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-300">
                            Select your primary service interest in the form and briefly describe your current email stack and objectives so our team can respond with clear next steps.
                        </p>
                        <div class="mt-6">
                            <a
                                href="#name"
                                class="group inline-flex items-center gap-2 rounded-full bg-brand-primary px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-black"
                            >
                                <span>Complete the Inquiry Form</span>
                                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
