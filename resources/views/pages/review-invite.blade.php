@extends('layouts.app')

@section('title', 'Submit Your Review — WeMailers Pvt. Ltd.')
@section('meta_description', 'Private verified client review submission page for WeMailers Pvt. Ltd.')

@section('content')
    <x-page-hero
        eyebrow="Verified Client Invite"
        title="Share Your Feedback"
        description="Thank you for partnering with WeMailers. Your honest feedback helps us improve and guide future clients."
    />

    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-2xl border border-brand-primary/20 bg-white px-5 py-4 shadow-2xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-primary">Verified Client Account</p>
                <p class="mt-1 font-display text-base font-bold text-brand-navy">{{ $client->company_name }}</p>
                <p class="text-xs text-slate-500">{{ $client->contact_name }} &middot; {{ $client->email }}</p>
            </div>

            @if (session('review_success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-center shadow-2xs">
                    <p class="font-display text-lg font-bold text-emerald-900">Thank you for your review!</p>
                    <p class="mt-2 text-sm text-emerald-800">{{ session('review_success') }}</p>
                    <a
                        href="{{ route('reviews') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover"
                    >
                        View Published Reviews
                    </a>
                </div>
            @elseif ($alreadySubmitted)
                <div class="rounded-2xl border border-surface-border bg-white p-8 text-center shadow-2xs">
                    <p class="font-display text-lg font-bold text-brand-navy">Review Already Submitted</p>
                    <p class="mt-2 text-sm text-slate-600">
                        We have already received a review for {{ $client->company_name }}. Thank you for your partnership!
                    </p>
                    <a
                        href="{{ route('reviews') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover"
                    >
                        View Client Reviews
                    </a>
                </div>
            @else
                <form
                    method="POST"
                    action="{{ route('reviews.invite.store', ['token' => $client->review_token]) }}"
                    class="space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8"
                >
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="client_name" class="block text-sm font-semibold text-brand-navy">
                                Your Name <span class="text-brand-primary">*</span>
                            </label>
                            <input
                                type="text"
                                id="client_name"
                                name="client_name"
                                value="{{ old('client_name', $client->contact_name) }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                            >
                            @error('client_name')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="role_or_company" class="block text-sm font-semibold text-brand-navy">
                                Role / Company
                            </label>
                            <input
                                type="text"
                                id="role_or_company"
                                name="role_or_company"
                                value="{{ old('role_or_company', $client->company_name) }}"
                                class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                            >
                            @error('role_or_company')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @php
                        $selectedRating = (int) old('rating', 5);
                    @endphp
                    <div data-star-rating>
                        <span class="block text-sm font-semibold text-brand-navy">
                            Rating <span class="text-brand-primary">*</span>
                        </span>
                        <div class="mt-2 flex items-center gap-1.5">
                            @for ($star = 1; $star <= 5; $star++)
                                <label
                                    data-star-label="{{ $star }}"
                                    class="cursor-pointer rounded-lg p-1 transition-transform hover:scale-110 focus-within:ring-2 focus-within:ring-brand-primary/40"
                                    title="Rate {{ $star }} out of 5 stars"
                                >
                                    <input
                                        type="radio"
                                        name="rating"
                                        value="{{ $star }}"
                                        class="sr-only"
                                        @checked($selectedRating === $star)
                                        required
                                    >
                                    <svg
                                        @class([
                                            'h-7 w-7 transition-colors',
                                            'text-amber-400' => $star <= $selectedRating,
                                            'text-gray-300' => $star > $selectedRating,
                                        ])
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true"
                                    >
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </label>
                            @endfor
                            <span data-star-value class="ml-2 text-xs font-semibold text-slate-600">{{ $selectedRating }} / 5</span>
                        </div>
                        @error('rating')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quote" class="block text-sm font-semibold text-brand-navy">
                            Your Review <span class="text-brand-primary">*</span>
                        </label>
                        <textarea
                            id="quote"
                            name="quote"
                            rows="4"
                            required
                            minlength="15"
                            maxlength="1000"
                            placeholder="Tell us about your experience working with WeMailers..."
                            class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                        >{{ old('quote') }}</textarea>
                        @error('quote')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        >
                            Submit Verified Review
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </section>
@endsection
