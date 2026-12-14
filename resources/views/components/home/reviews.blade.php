@php
    $reviews = \App\Models\ClientReview::publicList(featuredOnly: true);
@endphp

@if ($reviews->isNotEmpty())
    <section id="reviews" class="scroll-mt-20 border-t border-surface-border bg-surface-light py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                        Client Reviews
                    </span>
                    <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                        What our clients say about working with us.
                    </h2>
                </div>

                <a
                    href="{{ route('reviews') }}"
                    class="group inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-primary"
                >
                    <span class="underline decoration-surface-border underline-offset-4 group-hover:decoration-brand-primary">View all reviews</span>
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="auto-grid-lg mt-8">
                @foreach ($reviews as $review)
                    <article class="reveal flex flex-col justify-between rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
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
        </div>
    </section>
@endif
