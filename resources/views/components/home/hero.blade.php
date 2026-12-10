@php
    $disciplines = [
        ['label' => 'Email Marketing', 'href' => route('services').'#email-marketing'],
        ['label' => 'Marketing Automation', 'href' => route('services').'#marketing-automation'],
        ['label' => 'Social Media', 'href' => route('services').'#social-media-management'],
        ['label' => 'SEO & Content', 'href' => route('services').'#seo-content-marketing'],
        ['label' => 'Paid Advertising', 'href' => route('services').'#paid-advertising'],
        ['label' => 'Email Deliverability', 'href' => route('services').'#email-deliverability'],
    ];
@endphp

<section class="relative overflow-hidden border-b border-surface-border bg-gradient-to-b from-surface-light via-white to-white pb-12 pt-14 sm:pb-16 sm:pt-18 lg:pb-20 lg:pt-20">
    <div class="bg-grid-slate pointer-events-none absolute inset-0 [mask-image:radial-gradient(ellipse_at_top,white,transparent_75%)]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-primary/12 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 left-0 h-72 w-72 rounded-full bg-amber-300/20 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Concise Positioning & Actions --}}
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                    Digital Growth Agency
                </span>

                <h1 class="mt-5 font-display text-4xl font-extrabold tracking-[-0.03em] text-brand-navy sm:text-5xl lg:text-[3.35rem] lg:leading-[1.06]">
                    Marketing that connects.
                    <span class="text-brand-gradient">Automation</span> <span class="text-amber-500">that grows.</span>
                </h1>

                <p class="mt-4 max-w-lg text-base leading-[1.7] text-slate-600 sm:text-lg">
                    We help ambitious businesses attract customers, build relationships, and accelerate growth through smarter digital marketing.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <a
                        href="{{ route('contact') }}"
                        class="group inline-flex items-center gap-2 rounded-full bg-brand-primary px-6 py-3.5 text-sm font-semibold text-white shadow-sm shadow-brand-primary/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                    >
                        <span>Let's Talk Growth</span>
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('services') }}"
                        class="inline-flex items-center justify-center rounded-full border border-surface-border bg-white px-6 py-3.5 text-sm font-semibold text-brand-navy shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/40 hover:bg-surface-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                    >
                        Explore Services
                    </a>
                </div>
            </div>

            {{-- Right Column: Bright Framed Agency Visual --}}
            <div class="lg:col-span-6">
                <div class="rounded-2xl border border-surface-border bg-white p-2.5 shadow-xl shadow-slate-200/70">
                    <div class="overflow-hidden rounded-xl">
                        <img
                            src="{{ asset('images/hero-agency.jpg') }}"
                            alt="Digital marketing specialists collaborating on laptops for international client campaigns"
                            class="aspect-[16/10] w-full object-cover object-center"
                            fetchpriority="high"
                        >
                    </div>
                    <div class="mt-2.5 grid grid-cols-3 divide-x divide-surface-border rounded-xl bg-surface-light px-3 py-3 text-center text-xs">
                        <div class="px-2">
                            <span class="block font-semibold text-brand-primary">Authentication</span>
                            <span class="mt-0.5 block text-slate-600">SPF · DKIM · DMARC</span>
                        </div>
                        <div class="px-2">
                            <span class="block font-semibold text-brand-primary">Automation</span>
                            <span class="mt-0.5 block text-slate-600">ESP &amp; CRM Flows</span>
                        </div>
                        <div class="px-2">
                            <span class="block font-semibold text-brand-primary">Acquisition</span>
                            <span class="mt-0.5 block text-slate-600">SEO · Social · Paid</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Clean Horizontal Discipline Pills --}}
        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-surface-border pt-6 lg:mt-12">
            <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                Core Disciplines
            </span>
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($disciplines as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="rounded-full border border-surface-border bg-white px-4 py-1.5 text-xs font-semibold text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
