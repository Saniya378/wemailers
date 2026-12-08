<footer class="border-t border-slate-800 bg-brand-navy text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
            {{-- Brand Overview --}}
            <div class="lg:col-span-5">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center rounded-lg py-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-teal"
                    aria-label="WeMailers Pvt. Ltd. — Home"
                >
                    <x-brand-logo variant="light" size="lg" />
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-300">
                    WeMailers Pvt. Ltd. is a digital marketing agency helping international businesses build measurable growth across email marketing, lifecycle automation, and performance channels.
                </p>
                <p class="mt-4 text-sm text-slate-400">
                    <a
                        href="https://wemailers.com"
                        class="text-brand-teal transition-colors hover:text-white"
                        rel="noopener noreferrer"
                    >
                        https://wemailers.com
                    </a>
                </p>
            </div>

            {{-- Company Links --}}
            <div class="lg:col-span-3">
                <h2 class="font-display text-sm font-semibold uppercase tracking-wider text-white">
                    Company
                </h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-white">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="transition-colors hover:text-white">Services</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="transition-colors hover:text-white">About Us</a>
                    </li>
                    <li>
                        <a href="{{ route('team') }}" class="transition-colors hover:text-white">Our Team</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="transition-colors hover:text-white">Contact</a>
                    </li>
                </ul>
            </div>

            {{-- Core Capabilities --}}
            <div class="lg:col-span-4">
                <h2 class="font-display text-sm font-semibold uppercase tracking-wider text-white">
                    Core Focus
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    <li>Email Marketing &amp; Deliverability</li>
                    <li>Lifecycle &amp; CRM Automation</li>
                    <li>International Digital Growth Strategy</li>
                    <li>Conversion &amp; Retention Optimization</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-slate-800 pt-8 text-xs text-slate-400 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} WeMailers Pvt. Ltd. All rights reserved.</p>
            <p>Corporate Digital Marketing Agency</p>
        </div>
    </div>
</footer>
