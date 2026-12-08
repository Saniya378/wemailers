<section id="contact" class="scroll-mt-20 bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal>
        <div class="relative overflow-hidden rounded-3xl bg-brand-navy px-6 py-14 text-center shadow-xl sm:px-12 sm:py-16 lg:px-16">
            {{-- Subtle Decorative Accents --}}
            <div class="pointer-events-none absolute -left-20 -top-20 h-64 w-64 rounded-full bg-brand-primary/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-20 -right-20 h-64 w-64 rounded-full bg-brand-teal/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-teal">
                    Start a Conversation
                </span>

                <h2 class="mt-5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Ready to Strengthen Your Email &amp; Lifecycle Marketing?
                </h2>

                <p class="mt-4 text-base leading-relaxed text-slate-300 sm:text-lg">
                    Tell us about your business goals, current email stack, and target markets. We will share a clear, practical perspective on where to start.
                </p>

                <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-primary px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-teal"
                    >
                        Contact Our Team
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('services') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/5 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-teal"
                    >
                        Review Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
