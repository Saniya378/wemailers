@extends('layouts.app')

@section('title', 'Client Reviews — WeMailers Pvt. Ltd.')
@section('meta_description', 'Read verified client reviews and feedback for WeMailers Pvt. Ltd. across email marketing, lifecycle automation, and digital growth.')

@section('content')
    <x-page-hero
        eyebrow="Client Reviews"
        title="What Our Clients Say"
        description="Verified feedback from businesses partnering with WeMailers across email marketing, automation, and digital growth."
    >
        <a
            href="#submit-review"
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-navy motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Leave a Review</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a
            href="{{ route('contact') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary hover:bg-brand-primary hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Work With Us</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($reviews->isEmpty())
                <div class="mx-auto max-w-xl rounded-2xl border border-surface-border bg-white p-10 text-center shadow-2xs">
                    <p class="font-display text-lg font-bold text-brand-navy">No reviews published yet</p>
                    <p class="mt-2 text-sm text-slate-600">
                        Verified client reviews will appear here as they are published from our team.
                    </p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($reviews as $review)
                        <article class="flex flex-col justify-between rounded-2xl border border-surface-border bg-white p-6 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/35 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                            <div>
                                <div class="flex items-center gap-1 text-amber-500" aria-label="{{ $review->rating }} out of 5 stars">
                                    @for ($i = 0; $i < $review->rating; $i++)
                                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>

                                <blockquote class="mt-4 text-sm leading-relaxed text-slate-600">
                                    &ldquo;{{ $review->quote }}&rdquo;
                                </blockquote>
                            </div>

                            <div class="mt-6 border-t border-surface-border pt-4">
                                <p class="font-display text-sm font-bold text-brand-navy">{{ $review->client_name }}</p>
                                @if ($review->role_or_company)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $review->role_or_company }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id="submit-review" class="border-t border-surface-border bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="inline-flex items-center rounded-full border border-brand-primary/20 bg-brand-primary-soft px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-brand-primary">
                    Verified Clients Only
                </span>
                <h2 class="mt-4 font-display text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">
                    Share Your Experience With WeMailers
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Worked with us on a campaign or project? Enter the email registered with your client account to submit a verified review.
                </p>
            </div>

            @if (session('review_success'))
                <div class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm font-medium text-emerald-800">
                    {{ session('review_success') }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('reviews.store') }}#submit-review"
                class="mt-8 space-y-5 rounded-2xl border border-surface-border bg-surface-light p-6 shadow-2xs sm:p-8"
            >
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label for="website_url">Website</label>
                    <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="review_email" class="block text-sm font-semibold text-brand-navy">
                            Registered Client Email <span class="text-brand-primary">*</span>
                        </label>
                        <input
                            type="email"
                            id="review_email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="name@yourcompany.com"
                            class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="client_name" class="block text-sm font-semibold text-brand-navy">
                            Your Name <span class="text-brand-primary">*</span>
                        </label>
                        <input
                            type="text"
                            id="client_name"
                            name="client_name"
                            value="{{ old('client_name') }}"
                            required
                            placeholder="e.g. Sarah Jenkins"
                            class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                        >
                        @error('client_name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role_or_company" class="block text-sm font-semibold text-brand-navy">
                            Role / Company (optional)
                        </label>
                        <input
                            type="text"
                            id="role_or_company"
                            name="role_or_company"
                            value="{{ old('role_or_company') }}"
                            placeholder="e.g. Head of Growth, Acme Inc."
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
                        placeholder="Share what it was like working with WeMailers and the results you achieved..."
                        class="mt-1.5 w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                    >{{ old('quote') }}</textarea>
                    @error('quote')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                    <p class="text-xs text-slate-500">
                        All client reviews are verified and approved by our team before appearing publicly.
                    </p>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                    >
                        Submit Verified Review
                    </button>
                </div>
            </form>
        </div>
    </section>

    <x-home.cta />
@endsection
