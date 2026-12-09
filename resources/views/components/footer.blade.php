<footer class="relative overflow-hidden border-t border-surface-border bg-[#F5F5F5] text-gray-700">
    {{-- Subtle Topographic Contour Pattern --}}
    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.45]" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <pattern id="footer-topo" width="160" height="160" patternUnits="userSpaceOnUse">
                <path d="M0 40 Q 40 15, 80 40 T 160 40" fill="none" stroke="#E5E7EB" stroke-width="1" />
                <path d="M0 80 Q 40 55, 80 80 T 160 80" fill="none" stroke="#E5E7EB" stroke-width="1" />
                <path d="M0 120 Q 40 95, 80 120 T 160 120" fill="none" stroke="#E5E7EB" stroke-width="1" />
                <path d="M20 0 Q 55 40, 20 80 T 20 160" fill="none" stroke="#E5E7EB" stroke-width="0.8" />
                <path d="M100 0 Q 135 40, 100 80 T 100 160" fill="none" stroke="#E5E7EB" stroke-width="0.8" />
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#footer-topo)" />
    </svg>

    <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-14 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-10 md:flex-row md:items-start">
            {{-- Left: Clean Brand Logo + Tagline --}}
            <div class="max-w-sm">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center rounded-lg py-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
                    aria-label="WeMailers Pvt. Ltd. — Home"
                >
                    <x-brand-logo variant="dark" size="lg" />
                </a>

                <p class="mt-3 text-sm leading-relaxed text-gray-600">
                    International email &amp; lifecycle marketing agency built for dependable inbox growth.
                </p>
            </div>

            {{-- Right: Two Clean Link Columns + Contact Pill CTA --}}
            <div class="flex flex-col items-start md:items-end">
                <div class="grid grid-cols-2 gap-12 sm:gap-16">
                    <div>
                        <h2 class="font-display text-sm font-bold text-brand-navy">
                            About Us
                        </h2>
                        <ul class="mt-3 space-y-2 text-sm text-gray-600">
                            <li><a href="{{ route('about') }}" class="transition-colors hover:text-brand-primary">Our Story</a></li>
                            <li><a href="{{ route('team') }}" class="transition-colors hover:text-brand-primary">Team</a></li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="font-display text-sm font-bold text-brand-navy">
                            Services
                        </h2>
                        <ul class="mt-3 space-y-2 text-sm text-gray-600">
                            <li><a href="{{ route('services') }}#email-marketing" class="transition-colors hover:text-brand-primary">Email Marketing</a></li>
                            <li><a href="{{ route('services') }}#marketing-automation" class="transition-colors hover:text-brand-primary">Automation</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-7">
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center rounded-full bg-brand-primary px-7 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                    >
                        Contact Now
                    </a>
                </div>
            </div>
        </div>

        {{-- Centered Bottom Copyright + Legal Links --}}
        <div class="mt-12 flex flex-col items-center justify-center gap-2 border-t border-gray-200/80 pt-6 text-center text-xs text-gray-500 sm:flex-row sm:gap-6">
            <p>&copy; {{ date('Y') }} WeMailers Pvt. Ltd. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('privacy') }}" class="transition-colors hover:text-brand-primary">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="transition-colors hover:text-brand-primary">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
