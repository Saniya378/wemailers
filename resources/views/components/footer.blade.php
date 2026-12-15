@php
    $linkedinUrl = \App\Models\Setting::getValue('linkedin_url') ?: 'https://www.linkedin.com/company/wemailer-pvt-limited/';
    $facebookUrl = \App\Models\Setting::getValue('facebook_url') ?: 'https://www.facebook.com/wemailers';
    $whatsappRaw = trim((string) (\App\Models\Setting::getValue('whatsapp_url') ?: 'https://wa.me/923000000000'));
    if ($whatsappRaw !== '' && ! str_starts_with($whatsappRaw, 'http://') && ! str_starts_with($whatsappRaw, 'https://')) {
        $waDigits = preg_replace('/\D+/', '', $whatsappRaw) ?? '';
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '92'.substr($waDigits, 1);
        }
        $whatsappUrl = $waDigits !== '' ? 'https://wa.me/'.$waDigits : 'https://wa.me/923000000000';
    } else {
        $whatsappUrl = $whatsappRaw;
    }
    $contactEmail = \App\Models\Setting::getValue('contact_email') ?: 'hello@wemailers.com';
    $contactPhone = \App\Models\Setting::getValue('contact_phone') ?: '+92 300 000 0000';
    $contactAddress = \App\Models\Setting::getValue('contact_address') ?: 'Lahore, Pakistan · Serving Global Clients';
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

    <div class="relative mx-auto max-w-7xl px-4 pb-5 pt-9 sm:px-6 lg:px-8">
        <div class="grid items-start gap-8 md:grid-cols-12">
            {{-- Left: Logo + Tagline + Social Icons --}}
            <div class="flex flex-col gap-3 md:col-span-5">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex w-fit items-center rounded-lg py-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
                    aria-label="WeMailers Pvt. Ltd. — Home"
                >
                    <x-brand-logo variant="dark" size="md" />
                </a>

                <p class="max-w-sm text-xs leading-relaxed text-gray-600">
                    Full-service digital marketing agency built for measurable brand visibility, email deliverability, and customer growth.
                </p>

                <div class="flex items-center gap-2.5 pt-1">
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
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WeMailers on WhatsApp"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-[#25D366] hover:bg-[#25D366] hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.75 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.14-.96-.32-1.65-.62-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.83 2.02.9 2.17.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.97 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Middle: Quick Links --}}
            <div class="md:col-span-3">
                <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-brand-navy">Quick Links</h3>
                <nav class="mt-3 flex flex-col gap-2 text-xs text-gray-600" aria-label="Footer Navigation">
                    <a href="{{ route('about') }}" class="w-fit transition-colors hover:text-brand-primary">About Us</a>
                    <a href="{{ route('services') }}" class="w-fit transition-colors hover:text-brand-primary">Services</a>
                    <a href="{{ route('team') }}" class="w-fit transition-colors hover:text-brand-primary">Team</a>
                    <a href="{{ route('privacy') }}" class="w-fit transition-colors hover:text-brand-primary">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="w-fit transition-colors hover:text-brand-primary">Terms of Service</a>
                </nav>
            </div>

            {{-- Right: Contact Details --}}
            <div class="md:col-span-4">
                <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-brand-navy">Contact Details</h3>
                <ul class="mt-3 space-y-2.5 text-xs text-gray-600">
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <a href="mailto:{{ $contactEmail }}" class="transition-colors hover:text-brand-primary">
                            {{ $contactEmail }}
                        </a>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}" class="transition-colors hover:text-brand-primary">
                            {{ $contactPhone }}
                        </a>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $contactAddress }}</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Centered Bottom Copyright --}}
        <div class="mt-8 border-t border-gray-200/80 pt-4 text-center text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} WeMailers Pvt. Ltd. All rights reserved.</p>
        </div>
    </div>
</footer>
