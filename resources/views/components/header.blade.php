@php
    $navLinks = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Services', 'href' => route('services'), 'active' => request()->routeIs('services')],
        ['label' => 'About', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Our Team', 'href' => route('team'), 'active' => request()->routeIs('team')],
        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-surface-border/80 bg-white/95 backdrop-blur-md">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        {{-- Brand --}}
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center rounded-lg py-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary"
            aria-label="WeMailers Pvt. Ltd. — Home"
        >
            <x-brand-logo variant="dark" size="md" />
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-8 md:flex" aria-label="Primary Navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @class([
                        'relative py-1 text-sm font-medium transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-primary',
                        'text-brand-primary' => $link['active'],
                        'text-slate-600 hover:text-brand-navy' => ! $link['active'],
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
                class="inline-flex items-center justify-center rounded-lg bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover hover:shadow-md active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
            >
                Get in Touch
            </a>
        </div>

        {{-- Mobile Menu Toggle --}}
        <button
            type="button"
            data-mobile-menu-toggle
            aria-expanded="false"
            aria-controls="mobile-navigation"
            aria-label="Toggle navigation menu"
            class="inline-flex items-center justify-center rounded-lg border border-surface-border p-2.5 text-brand-navy transition-colors hover:bg-surface-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary md:hidden"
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
        class="hidden border-t border-surface-border bg-white md:hidden"
    >
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Mobile Navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @class([
                        'rounded-lg px-3 py-2.5 text-base font-medium transition-colors',
                        'bg-surface-light text-brand-primary' => $link['active'],
                        'text-slate-700 hover:bg-surface-light hover:text-brand-navy' => ! $link['active'],
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="mt-3 border-t border-surface-border pt-3">
                <a
                    href="{{ route('contact') }}"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-brand-primary px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-primary-hover"
                >
                    Get in Touch
                </a>
            </div>
        </nav>
    </div>
</header>
