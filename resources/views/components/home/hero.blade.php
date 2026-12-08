<section class="relative overflow-hidden bg-gradient-to-b from-surface-light via-white to-white pb-16 pt-14 sm:pb-20 sm:pt-20 lg:pb-24 lg:pt-24">
    {{-- Subtle architectural dot grid & ambient glow --}}
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] opacity-35" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-brand-primary/10 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-0 left-0 h-80 w-80 rounded-full bg-brand-teal/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Copy & CTAs --}}
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-primary shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                    Global Digital Marketing Agency
                </span>

                <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-brand-navy sm:text-5xl lg:text-[3.15rem] lg:leading-[1.12]">
                    Precision Email &amp; Digital Marketing for
                    <span class="text-brand-primary">International Growth</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-[1.7] text-slate-600 sm:text-lg">
                    WeMailers Pvt. Ltd. partners with ambitious businesses worldwide to build high-converting email programs, automated customer journeys, and scalable retention systems engineered for long-term revenue.
                </p>

                <div class="mt-8 flex flex-col gap-3.5 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-primary px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover hover:shadow-md active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
                    >
                        Schedule a Discovery Call
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('services') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-7 py-3.5 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/40 hover:bg-surface-light active:translate-y-0 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
                    >
                        Explore Our Services
                    </a>
                </div>

                {{-- Core Focus Strip --}}
                <dl class="mt-10 grid grid-cols-1 gap-4 border-t border-surface-border pt-7 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Core Discipline</dt>
                        <dd class="mt-1 font-display text-sm font-bold text-brand-navy">Email &amp; Lifecycle Strategy</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Technical Edge</dt>
                        <dd class="mt-1 font-display text-sm font-bold text-brand-navy">Deliverability &amp; Infrastructure</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Market Scope</dt>
                        <dd class="mt-1 font-display text-sm font-bold text-brand-navy">International B2B &amp; D2C</dd>
                    </div>
                </dl>
            </div>

            {{-- Right Column: Email Marketing & Automation Dashboard Visual --}}
            <div class="lg:col-span-6">
                <div class="relative overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xl shadow-brand-navy/10 ring-1 ring-brand-navy/5">
                    {{-- Dashboard Window Top Bar --}}
                    <div class="flex items-center justify-between border-b border-surface-border bg-surface-light/80 px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300" aria-hidden="true"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300" aria-hidden="true"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300" aria-hidden="true"></span>
                            <span class="ml-2 text-xs font-semibold text-brand-navy">Lifecycle Automation Workspace</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-teal/12 px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                            Workflow Active
                        </span>
                    </div>

                    <div class="p-5 sm:p-6">
                        {{-- Authentication & Infrastructure Bar --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-surface-border bg-surface-light/60 px-4 py-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sender Authentication</p>
                                <p class="mt-0.5 font-display text-sm font-bold text-brand-navy">Primary Inbox Readiness</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="rounded-md border border-brand-teal/30 bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark">SPF Valid</span>
                                <span class="rounded-md border border-brand-teal/30 bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark">DKIM Signed</span>
                                <span class="rounded-md border border-brand-teal/30 bg-white px-2.5 py-1 text-[11px] font-semibold text-brand-teal-dark">DMARC Policy</span>
                            </div>
                        </div>

                        {{-- Visual Automation Flow Nodes --}}
                        <div class="mt-5 space-y-3">
                            {{-- Node 1: Trigger --}}
                            <div class="flex items-center justify-between rounded-xl border border-brand-primary/25 bg-brand-primary/[0.04] p-4">
                                <div class="flex items-center gap-3.5">
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-primary text-white">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-primary">Trigger</p>
                                        <p class="font-display text-sm font-bold text-brand-navy">New International Lead Captured</p>
                                    </div>
                                </div>
                                <span class="hidden rounded-md bg-white px-2.5 py-1 text-[11px] font-medium text-slate-600 shadow-xs sm:inline-block">
                                    Real-time Sync
                                </span>
                            </div>

                            {{-- Connector --}}
                            <div class="flex justify-center" aria-hidden="true">
                                <div class="h-4 w-px bg-slate-300"></div>
                            </div>

                            {{-- Node 2: Split / Segmentation --}}
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-surface-border bg-white p-3.5 shadow-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-dark">Segment A</span>
                                        <span class="h-2 w-2 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                    </div>
                                    <p class="mt-1 font-display text-sm font-bold text-brand-navy">B2B Decision Makers</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Time-zone aligned onboarding &amp; consultative sequence</p>
                                </div>

                                <div class="rounded-xl border border-surface-border bg-white p-3.5 shadow-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-primary">Segment B</span>
                                        <span class="h-2 w-2 rounded-full bg-brand-primary" aria-hidden="true"></span>
                                    </div>
                                    <p class="mt-1 font-display text-sm font-bold text-brand-navy">D2C Returning Buyers</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Behavioral product nurture &amp; retention cadence</p>
                                </div>
                            </div>

                            {{-- Connector --}}
                            <div class="flex justify-center" aria-hidden="true">
                                <div class="h-4 w-px bg-slate-300"></div>
                            </div>

                            {{-- Node 3: Optimization & Reporting --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-800 bg-brand-navy p-4 text-white">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10 text-brand-teal">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal">Continuous QA</p>
                                        <p class="font-display text-sm font-bold text-white">A/B Testing &amp; Cohort Attribution</p>
                                    </div>
                                </div>
                                <span class="rounded-md bg-white/10 px-2.5 py-1 text-[11px] font-medium text-slate-200">
                                    Deliverability Monitored
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
