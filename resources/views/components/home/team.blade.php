@props([
    'members' => null,
    'eyebrow' => 'Meet Our Team',
    'title' => 'The specialists behind every campaign.',
    'description' => 'Experienced practitioners across lead generation, marketing automation, and email strategy.',
    'bgClass' => 'bg-white',
    'showPageLink' => true,
])

@php
    $teamMembers = $members ?? \App\Models\TeamMember::publicList();
@endphp

<section id="team" class="scroll-mt-20 border-t border-surface-border {{ $bgClass }} py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-primary/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-brand-primary">
                    {{ $eyebrow }}
                </span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.025em] text-brand-navy sm:text-4xl">
                    {{ $title }}
                </h2>
                @if ($description)
                    <p class="mt-3 text-base leading-relaxed text-slate-600">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @if ($showPageLink)
                <a
                    href="{{ route('team') }}"
                    class="group inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-primary"
                >
                    <span class="underline decoration-surface-border underline-offset-4 group-hover:decoration-brand-primary">View full team</span>
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endif
        </div>

        <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($teamMembers as $member)
                <article class="reveal group rounded-2xl border border-surface-border bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-brand-primary/35 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                    <div class="aspect-[4/4] w-full overflow-hidden rounded-xl bg-surface-light ring-1 ring-inset ring-black/5">
                        @if (! empty($member['photo']))
                            <img
                                src="{{ $member['photo'] }}"
                                alt="{{ $member['name'] }} — {{ $member['designation'] }}"
                                class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
                                loading="lazy"
                            >
                        @else
                            <div class="bg-brand-gradient relative flex h-full w-full items-center justify-center text-white">
                                <div class="bg-grid-dark pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
                                <span class="relative font-display text-4xl font-extrabold tracking-tight text-white">
                                    {{ $member['monogram'] ?? 'WM' }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-4 px-1 pb-1">
                        <div>
                            <h3 class="font-display text-lg font-bold text-brand-navy">
                                {{ $member['name'] }}
                            </h3>
                            <p class="mt-0.5 text-sm text-slate-600">
                                {{ $member['designation'] }}
                            </p>
                        </div>

                        @if (! empty($member['linkedin_url']) || ! empty($member['figma_url']) || ! empty($member['upwork_url']) || ! empty($member['fiverr_url']))
                            <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                @if (! empty($member['linkedin_url']))
                                    <a
                                        href="{{ $member['linkedin_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="LinkedIn"
                                        aria-label="{{ $member['name'] }} on LinkedIn"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-surface-border text-brand-navy transition-colors hover:border-brand-primary hover:text-brand-primary"
                                    >
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                        </svg>
                                    </a>
                                @endif

                                @if (! empty($member['figma_url']))
                                    <a
                                        href="{{ $member['figma_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Figma"
                                        aria-label="{{ $member['name'] }} on Figma"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-surface-border text-brand-navy transition-colors hover:border-brand-primary hover:text-brand-primary"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5H9.25a3.25 3.25 0 000 6.5H12m0-6.5v6.5m0-6.5h2.75a3.25 3.25 0 010 6.5H12m0 0H9.25a3.25 3.25 0 000 6.5H12m0-6.5v6.5m0-6.5a3.25 3.25 0 110 6.5m0 0H9.25a3.25 3.25 0 103.25 3.25V15.5z" />
                                        </svg>
                                    </a>
                                @endif

                                @if (! empty($member['upwork_url']))
                                    <a
                                        href="{{ $member['upwork_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Upwork"
                                        aria-label="{{ $member['name'] }} on Upwork"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-surface-border text-[11px] font-extrabold text-brand-navy transition-colors hover:border-brand-primary hover:text-brand-primary"
                                    >
                                        Up
                                    </a>
                                @endif

                                @if (! empty($member['fiverr_url']))
                                    <a
                                        href="{{ $member['fiverr_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Fiverr"
                                        aria-label="{{ $member['name'] }} on Fiverr"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-surface-border text-[11px] font-extrabold text-brand-navy transition-colors hover:border-brand-primary hover:text-brand-primary"
                                    >
                                        fi
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
