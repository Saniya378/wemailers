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
            class="group inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Start a Project</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a
            href="{{ route('services') }}"
            class="group inline-flex items-center justify-center gap-2 rounded-full border border-surface-border bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-black hover:bg-black hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-y-0"
        >
            <span>Explore Services</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </x-page-hero>

    <section class="bg-surface-light py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Search & Case Study Dropdown Filter Bar --}}
            <form
                method="GET"
                action="{{ route('portfolio') }}"
                class="mx-auto mb-8 flex max-w-3xl flex-col gap-3 rounded-2xl border border-surface-border bg-white p-3 shadow-2xs sm:flex-row sm:items-center"
            >
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by project or business name..."
                        class="w-full rounded-xl border border-surface-border bg-surface-light/60 py-2.5 pl-10 pr-4 text-sm text-brand-navy focus:border-brand-primary focus:bg-white focus:outline-none"
                    >
                </div>

                <select
                    name="category"
                    aria-label="Filter by case study"
                    class="w-full rounded-xl border border-surface-border bg-surface-light/60 px-4 py-2.5 text-sm font-medium text-brand-navy focus:border-brand-primary focus:bg-white focus:outline-none sm:w-56"
                >
                    <option value="">All Case Studies</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($activeCategory === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-black sm:flex-none"
                    >
                        <span>Search</span>
                    </button>

                    @if ($search !== '' || $activeCategory !== '')
                        <a
                            href="{{ route('portfolio') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-amber-400 hover:bg-amber-50"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($projects->isEmpty())
                <div class="mx-auto max-w-xl rounded-2xl border border-surface-border bg-white p-10 text-center shadow-2xs">
                    <p class="font-display text-lg font-bold text-brand-navy">
                        {{ ($search !== '' || $activeCategory !== '') ? 'No matching projects found' : 'Portfolio updates coming soon' }}
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ ($search !== '' || $activeCategory !== '')
                            ? 'Try a different project title, case study, or reset your filters to view all completed projects.'
                            : 'Verified completed projects and case studies will appear here as they are published by our team.' }}
                    </p>
                    <a
                        href="{{ ($search !== '' || $activeCategory !== '') ? route('portfolio') : route('contact') }}"
                        class="group mt-6 inline-flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-black"
                    >
                        <span>{{ ($search !== '' || $activeCategory !== '') ? 'Show All Projects' : 'Request Relevant Samples' }}</span>
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            @else
                <div>
                    <div class="mb-7 border-b border-surface-border pb-4">
                        <h2 class="font-display text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">
                            Completed Projects
                        </h2>
                    </div>

                    <div class="auto-grid-lg">
                        @foreach ($projects as $index => $item)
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
                                                    @if ($item->business_name)
                                                        <span class="text-xs font-medium text-slate-500">{{ $item->business_name }}</span>
                                                    @endif
                                                </div>

                                                <h3 class="mt-3 font-display text-lg font-bold text-brand-navy transition-colors group-hover:text-brand-primary">
                                                    <button
                                                        type="button"
                                                        data-case-study-trigger="{{ $index }}"
                                                        class="text-left focus:outline-none"
                                                    >
                                                        {{ $item->title }}
                                                    </button>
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

                                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                                    <button
                                                        type="button"
                                                        data-case-study-trigger="{{ $index }}"
                                                        class="group/btn inline-flex items-center gap-1.5 rounded-full bg-brand-primary px-4 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-black"
                                                    >
                                                        <span>View Case Study</span>
                                                        <span class="transition-transform duration-200 group-hover/btn:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                                    </button>

                                                    @if ($item->project_url)
                                                        <a
                                                            href="{{ $item->project_url }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="group/ext inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:border-black hover:bg-black hover:text-white"
                                                        >
                                                            <span>View on {{ $item->platform }}</span>
                                                            <span class="transition-transform duration-200 group-hover/ext:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-home.cta />

    @php
        $serializedProjects = $projects->map(function ($p) {
            $tools = array_values(array_filter(array_map('trim', explode(',', (string) $p->case_study_tools))));
            $blocks = collect($p->case_study_blocks ?? [])->map(function ($b) {
                $type = $b['type'] ?? '';
                return [
                    'type' => $type,
                    'heading' => $b['heading'] ?? '',
                    'body' => $b['body'] ?? '',
                    'image_url' => ($type === 'image' && ! empty($b['image_path'])) ? asset($b['image_path']) : null,
                    'caption' => $b['caption'] ?? '',
                ];
            })->values()->all();

            return [
                'id' => $p->id,
                'title' => $p->title,
                'category' => $p->category,
                'platform' => $p->platform,
                'business_name' => $p->business_name,
                'summary' => $p->summary,
                'image_url' => $p->imageUrl(),
                'project_url' => $p->project_url,
                'tools' => $tools,
                'blocks' => $blocks,
                'team_member' => $p->teamMember ? [
                    'name' => $p->teamMember->name,
                    'designation' => $p->teamMember->designation,
                    'photo_url' => $p->teamMember->photo_path ? asset($p->teamMember->photo_path) : null,
                    'monogram' => $p->teamMember->monogram,
                ] : null,
            ];
        })->values();
    @endphp

    {{-- Behance-Style Case Study Popup Modal --}}
    <div
        data-case-study-modal
        class="fixed inset-0 z-50 hidden items-center justify-center bg-brand-navy/65 p-3 backdrop-blur-xs sm:p-5"
        role="dialog"
        aria-modal="true"
        aria-labelledby="case-study-modal-title"
    >
        <div class="relative max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-3xl border border-surface-border bg-white shadow-2xl">
            <button
                type="button"
                data-case-study-close
                aria-label="Close case study"
                class="sticky float-right right-4 top-4 z-10 mr-4 mt-4 inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-xs transition-colors hover:border-black hover:bg-black hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="p-5 sm:p-8">
                <div data-cs-badges class="flex flex-wrap items-center gap-2 pr-10"></div>
                <h2 id="case-study-modal-title" data-cs-title class="mt-3 font-display text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"></h2>
                <p data-cs-summary class="mt-3 text-sm leading-[1.75] text-slate-600 sm:text-base"></p>
                <div data-cs-tools class="mt-4 flex flex-wrap items-center gap-2"></div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-surface-border pt-5">
                    <div data-cs-member></div>
                    <div data-cs-actions class="flex flex-wrap items-center gap-2.5"></div>
                </div>
            </div>

            <div class="border-t border-surface-border bg-[#F8FAFC] p-5 sm:p-8">
                <div data-cs-canvas class="space-y-6"></div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const projects = @json($serializedProjects);
            const modal = document.querySelector('[data-case-study-modal]');
            if (!modal || !projects.length) return;

            const badgesEl = modal.querySelector('[data-cs-badges]');
            const titleEl = modal.querySelector('[data-cs-title]');
            const summaryEl = modal.querySelector('[data-cs-summary]');
            const toolsEl = modal.querySelector('[data-cs-tools]');
            const memberEl = modal.querySelector('[data-cs-member]');
            const actionsEl = modal.querySelector('[data-cs-actions]');
            const canvasEl = modal.querySelector('[data-cs-canvas]');
            const closeBtn = modal.querySelector('[data-case-study-close]');
            const contactUrl = @json(route('contact'));

            const esc = (str) => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            };

            const openModal = (index) => {
                const p = projects[index];
                if (!p) return;

                let badgesHtml = `<span class="inline-flex rounded-full border border-amber-300/80 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">${esc(p.category)}</span>`;
                if (p.platform) {
                    badgesHtml += `<span class="inline-flex rounded-full border border-brand-primary/25 bg-brand-primary/8 px-3 py-1 text-xs font-semibold text-brand-primary">${esc(p.platform)}</span>`;
                }
                if (p.business_name) {
                    badgesHtml += `<span class="inline-flex rounded-full border border-surface-border bg-white px-3 py-1 text-xs font-semibold text-brand-navy">Business: ${esc(p.business_name)}</span>`;
                }
                badgesEl.innerHTML = badgesHtml;

                titleEl.textContent = p.title || '';
                summaryEl.textContent = p.summary || '';

                if (Array.isArray(p.tools) && p.tools.length > 0) {
                    toolsEl.innerHTML = `<span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tools Used:</span>` +
                        p.tools.map((t) => `<span class="rounded-lg border border-surface-border bg-surface-light px-2.5 py-1 text-xs font-medium text-brand-navy">${esc(t)}</span>`).join('');
                    toolsEl.classList.remove('hidden');
                } else {
                    toolsEl.innerHTML = '';
                    toolsEl.classList.add('hidden');
                }

                if (p.team_member) {
                    const m = p.team_member;
                    const avatar = m.photo_url
                        ? `<img src="${esc(m.photo_url)}" alt="${esc(m.name)}" class="h-9 w-9 rounded-full object-cover ring-1 ring-amber-300/80">`
                        : `<span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-amber-50 text-xs font-bold text-amber-700 ring-1 ring-amber-300">${esc(m.monogram || 'WM')}</span>`;
                    memberEl.innerHTML = `
                        <div class="flex items-center gap-3">
                            ${avatar}
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Delivered By</p>
                                <p class="text-xs font-bold text-brand-navy">${esc(m.name)}${m.designation ? ` <span class="font-normal text-slate-500">&middot; ${esc(m.designation)}</span>` : ''}</p>
                            </div>
                        </div>
                    `;
                } else {
                    memberEl.innerHTML = '';
                }

                let actionsHtml = '';
                if (p.project_url) {
                    actionsHtml += `
                        <a href="${esc(p.project_url)}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-white px-4 py-2 text-xs font-semibold text-brand-navy shadow-2xs transition-colors hover:border-black hover:bg-black hover:text-white">
                            <span>View on ${esc(p.platform)}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    `;
                }
                actionsHtml += `
                    <a href="${esc(contactUrl)}" class="group inline-flex items-center gap-1.5 rounded-full bg-brand-primary px-4 py-2 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-black">
                        <span>Start a Similar Project</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                `;
                actionsEl.innerHTML = actionsHtml;

                let canvasHtml = '';
                if (p.image_url) {
                    canvasHtml += `
                        <figure class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-sm">
                            <img src="${esc(p.image_url)}" alt="${esc(p.title)}" class="w-full object-cover">
                        </figure>
                    `;
                }

                if (Array.isArray(p.blocks) && p.blocks.length > 0) {
                    p.blocks.forEach((b) => {
                        if (b.type === 'text') {
                            canvasHtml += `
                                <div class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs sm:p-7">
                                    ${b.heading ? `<h3 class="font-display text-lg font-bold text-brand-navy sm:text-xl">${esc(b.heading)}</h3>` : ''}
                                    ${b.body ? `<div class="mt-2.5 whitespace-pre-line text-sm leading-[1.75] text-slate-600 sm:text-base">${esc(b.body)}</div>` : ''}
                                </div>
                            `;
                        } else if (b.type === 'image' && b.image_url) {
                            canvasHtml += `
                                <figure class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-sm">
                                    <img src="${esc(b.image_url)}" alt="${esc(b.caption || p.title)}" class="w-full object-cover" loading="lazy">
                                    ${b.caption ? `<figcaption class="border-t border-surface-border bg-white px-4 py-2.5 text-center text-xs font-medium text-slate-500">${esc(b.caption)}</figcaption>` : ''}
                                </figure>
                            `;
                        }
                    });
                } else if (!p.image_url) {
                    canvasHtml = `<div class="rounded-2xl border border-surface-border bg-white p-8 text-center text-sm text-slate-500">Detailed case study sections will be published soon.</div>`;
                }

                canvasEl.innerHTML = canvasHtml;
                modal.scrollTop = 0;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            };

            document.querySelectorAll('[data-case-study-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    openModal(Number(btn.getAttribute('data-case-study-trigger')));
                });
            });

            closeBtn?.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
@endsection
