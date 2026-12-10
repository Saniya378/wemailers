@extends('layouts.app')

@section('title', 'Portfolio — WeMailers Pvt. Ltd.')
@section('meta_description', 'Explore completed client projects delivered by the WeMailers Pvt. Ltd. team across Fiverr, Upwork, LinkedIn, and direct engagements.')

@section('content')
    <x-page-hero
        eyebrow="Our Work"
        title="Selected Client Portfolio"
        description="A curated showcase of completed client projects delivered by our team across Fiverr, Upwork, LinkedIn, and direct agency engagements."
    >
        <a
            href="{{ route('contact') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-navy motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Start a Project</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a
            href="{{ route('services') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-amber-400 hover:bg-[#FEF9C3]/70 motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Explore Services</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    <section class="bg-surface-light py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Search & Platform Dropdown Filter Bar --}}
            <form
                method="GET"
                action="{{ route('portfolio') }}"
                class="mx-auto mb-12 flex max-w-3xl flex-col gap-3 rounded-2xl border border-surface-border bg-white p-3 shadow-2xs sm:flex-row sm:items-center"
            >
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by project name or platform..."
                        class="w-full rounded-xl border border-surface-border bg-surface-light/60 py-2.5 pl-10 pr-4 text-sm text-brand-navy focus:border-brand-primary focus:bg-white focus:outline-none"
                    >
                </div>

                <select
                    name="platform"
                    aria-label="Filter by platform"
                    class="rounded-xl border border-surface-border bg-surface-light/60 px-4 py-2.5 text-sm font-medium text-brand-navy focus:border-brand-primary focus:bg-white focus:outline-none sm:w-48"
                >
                    <option value="">All Platforms</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform }}" @selected($activePlatform === $platform)>
                            {{ $platform }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy sm:flex-none"
                    >
                        <span>Search</span>
                    </button>

                    @if ($search !== '' || $activePlatform !== '')
                        <a
                            href="{{ route('portfolio') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-amber-400 hover:bg-amber-50"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($sections->isEmpty())
                <div class="mx-auto max-w-xl rounded-2xl border border-surface-border bg-white p-10 text-center shadow-2xs">
                    <p class="font-display text-lg font-bold text-brand-navy">
                        {{ ($search !== '' || $activePlatform !== '') ? 'No matching projects found' : 'Portfolio updates coming soon' }}
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ ($search !== '' || $activePlatform !== '')
                            ? 'Try a different project title, platform, or reset your filters to view all completed projects.'
                            : 'Verified completed projects across Fiverr, Upwork, LinkedIn, and direct engagements will appear here as they are published by our team.' }}
                    </p>
                    <a
                        href="{{ ($search !== '' || $activePlatform !== '') ? route('portfolio') : route('contact') }}"
                        class="mt-6 inline-flex items-center justify-center rounded-full bg-brand-primary px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-navy"
                    >
                        {{ ($search !== '' || $activePlatform !== '') ? 'Show All Projects' : 'Request Relevant Samples' }}
                    </a>
                </div>
            @else
                <div class="space-y-16">
                    @foreach ($sections as $platformName => $items)
                        <div id="platform-{{ \Illuminate\Support\Str::slug($platformName) }}">
                            <div class="mb-7 flex flex-wrap items-center justify-between gap-3 border-b border-surface-border pb-4">
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-widest text-amber-600">Completed Projects</span>
                                    <h2 class="mt-1 font-display text-2xl font-bold text-brand-navy">
                                        {{ $platformName }} Projects
                                    </h2>
                                </div>
                                <span class="rounded-full border border-amber-300/80 bg-amber-50 px-3.5 py-1 text-xs font-semibold text-amber-800">
                                    {{ $items->count() }} {{ \Illuminate\Support\Str::plural('Project', $items->count()) }}
                                </span>
                            </div>

                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($items as $item)
                                    <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-surface-border border-t-3 border-t-amber-400 bg-white shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-primary/40 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                                        @if ($item->imageUrl())
                                            <div class="aspect-16/10 overflow-hidden border-b border-surface-border bg-surface-light">
                                                <img
                                                    src="{{ $item->imageUrl() }}"
                                                    alt="{{ $item->title }}"
                                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                                    loading="lazy"
                                                >
                                            </div>
                                        @else
                                            <div class="flex aspect-16/10 items-center justify-center border-b border-surface-border bg-gradient-to-br from-[#E0F7FE] via-white to-[#FEF9C3] px-6 text-center">
                                                <div>
                                                    <span class="inline-block rounded-full border border-amber-300/80 bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-amber-800">
                                                        {{ $item->platform }}
                                                    </span>
                                                    <p class="mt-2 font-display text-base font-bold tracking-tight text-brand-navy">{{ $item->category }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="flex flex-1 flex-col justify-between p-6">
                                            <div>
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <span class="inline-flex rounded-full border border-amber-300/70 bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-800">
                                                        {{ $item->category }}
                                                    </span>
                                                    @if ($item->client_name)
                                                        <span class="text-xs font-medium text-slate-500">{{ $item->client_name }}</span>
                                                    @endif
                                                </div>

                                                <h3 class="mt-3 font-display text-lg font-bold text-brand-navy transition-colors group-hover:text-brand-primary">
                                                    @if ($item->project_url)
                                                        <a
                                                            href="{{ $item->project_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="after:absolute after:inset-0 focus:outline-none"
                                                        >
                                                            {{ $item->title }}
                                                        </a>
                                                    @else
                                                        {{ $item->title }}
                                                    @endif
                                                </h3>

                                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                                    {{ $item->summary }}
                                                </p>
                                            </div>

                                            <div class="mt-5 space-y-3 border-t border-surface-border pt-4">
                                                @if ($item->teamMember)
                                                    <div class="flex items-center gap-3">
                                                        @if ($item->teamMember->photo_path)
                                                            <img
                                                                src="{{ asset($item->teamMember->photo_path) }}"
                                                                alt="{{ $item->teamMember->name }}"
                                                                class="h-8 w-8 rounded-full object-cover ring-1 ring-amber-300/80"
                                                            >
                                                        @else
                                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-xs font-bold text-amber-700 ring-1 ring-amber-300">
                                                                {{ $item->teamMember->monogram }}
                                                            </span>
                                                        @endif
                                                        <div class="min-w-0">
                                                            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Completed By</p>
                                                            <p class="truncate text-xs font-semibold text-brand-navy">
                                                                {{ $item->teamMember->name }}
                                                                @if ($item->teamMember->designation)
                                                                    <span class="font-normal text-slate-500">&middot; {{ $item->teamMember->designation }}</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($item->project_url)
                                                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary transition-colors group-hover:text-amber-600">
                                                        <span>View on {{ $item->platform }}</span>
                                                        <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-home.cta />
@endsection
