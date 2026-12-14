@php
    $navLinks = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Services', 'href' => route('services'), 'active' => request()->routeIs('services')],
        ['label' => 'Portfolio', 'href' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
        ['label' => 'About', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Our Team', 'href' => route('team'), 'active' => request()->routeIs('team')],
        ['label' => 'Reviews', 'href' => route('reviews'), 'active' => request()->routeIs('reviews')],
        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp

<header data-site-header class="sticky top-0 z-50 border-b border-surface-border bg-white/95 text-brand-navy backdrop-blur-lg transition-shadow duration-200">
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        {{-- Brand --}}
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center rounded-lg py-1 transition-opacity hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
            aria-label="WeMailers Pvt. Ltd. — Home"
        >
            <x-brand-logo variant="dark" size="md" />
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-7 md:flex" aria-label="Primary Navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @if ($link['active']) aria-current="page" @endif
                    @class([
                        'relative py-1.5 text-sm font-medium transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary',
                        'text-brand-primary font-semibold after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-brand-primary' => $link['active'],
                        'text-gray-700 hover:text-brand-primary' => ! $link['active'],
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Desktop CTA --}}
        <div class="hidden items-center gap-3 md:flex">
            <a
                href="{{ route('contact') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition-all duration-200 hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
            >
                <span>Get in Touch</span>
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        {{-- Mobile Menu Toggle --}}
        <button
            type="button"
            data-mobile-menu-toggle
            aria-expanded="false"
            aria-controls="mobile-navigation"
            aria-label="Toggle navigation menu"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white/80 p-2.5 text-brand-navy transition-colors hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary md:hidden"
        >
            <svg data-icon-open class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg data-icon-close class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div
        id="mobile-navigation"
        data-mobile-menu
        class="hidden border-t border-slate-200 bg-slate-50 md:hidden"
    >
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Mobile Navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @if ($link['active']) aria-current="page" @endif
                    @class([
                        'rounded-lg px-3 py-2.5 text-base font-medium transition-colors',
                        'bg-white text-brand-primary font-semibold shadow-2xs' => $link['active'],
                        'text-slate-700 hover:bg-white hover:text-brand-navy' => ! $link['active'],
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="mt-3 border-t border-slate-200 pt-3">
                <a
                    href="{{ route('contact') }}"
                    class="group inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-primary px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-black"
                >
                    <span>Get in Touch</span>
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </nav>
    </div>
</header>
