@php
    $linkedinUrl = \App\Models\Setting::getValue('linkedin_url') ?: 'https://www.linkedin.com/company/wemailer-pvt-limited/';
    $facebookUrl = \App\Models\Setting::getValue('facebook_url') ?: 'https://www.facebook.com/wemailers';
@endphp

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

    <div class="relative mx-auto max-w-7xl px-4 pb-5 pt-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            {{-- Left: Logo + Short Tagline + Social Icons --}}
            <div class="flex flex-col gap-3">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex w-fit items-center rounded-lg py-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
                    aria-label="WeMailers Pvt. Ltd. — Home"
                >
                    <x-brand-logo variant="dark" size="md" />
                </a>

                <p class="max-w-md text-xs leading-relaxed text-gray-600">
                    Full-service digital marketing agency built for measurable brand visibility and customer growth.
                </p>

                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ $linkedinUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WeMailers on LinkedIn"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                        </svg>
                    </a>
                    <a
                        href="{{ $facebookUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WeMailers on Facebook"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Right: Clean Compact Links (No Legal Heading) --}}
            <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-gray-600" aria-label="Footer Navigation">
                <a href="{{ route('about') }}" class="transition-colors hover:text-brand-primary">Our Story</a>
                <a href="{{ route('team') }}" class="transition-colors hover:text-brand-primary">Team</a>
                <a href="{{ route('privacy') }}" class="transition-colors hover:text-brand-primary">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="transition-colors hover:text-brand-primary">Terms of Service</a>
            </nav>
        </div>

        {{-- Centered Bottom Copyright --}}
        <div class="mt-6 border-t border-gray-200/80 pt-4 text-center text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} WeMailers Pvt. Ltd. All rights reserved.</p>
        </div>
    </div>
</footer>
