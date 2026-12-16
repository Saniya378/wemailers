@props([
    'members' => null,
    'eyebrow' => 'Meet Our Team',
    'title' => 'The specialists behind every campaign.',
    'description' => 'Experienced practitioners across lead generation, marketing automation, and email strategy.',
    'bgClass' => 'bg-white',
    'showPageLink' => true,
])

@php
    $teamMembers = $members ?? \App\Models\TeamMember::publicList(featuredOnly: (bool) $showPageLink);
    $clientReviews = \App\Models\ClientReview::publicList();
@endphp

<section id="team" class="scroll-mt-20 border-t border-surface-border {{ $bgClass }} py-10 sm:py-12">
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

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($teamMembers as $index => $member)
                <article
                    data-team-card
                    data-member-index="{{ $index }}"
                    tabindex="0"
                    role="button"
                    aria-label="View {{ $member['name'] }}'s profile"
                    class="reveal group cursor-pointer rounded-2xl border border-surface-border bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-brand-primary/35 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                >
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
                                        onclick="event.stopPropagation()"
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
                                        onclick="event.stopPropagation()"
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
                                        onclick="event.stopPropagation()"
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
                                        onclick="event.stopPropagation()"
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

    {{-- Individual Team Member Popup Profile Modal --}}
    <div
        data-team-modal
        class="fixed inset-0 z-50 hidden items-center justify-center bg-brand-navy/65 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
        aria-labelledby="team-modal-name"
    >
        <div class="relative max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl border border-surface-border bg-white shadow-2xl">
            <button
                type="button"
                data-team-modal-close
                aria-label="Close profile"
                class="sticky float-right right-4 top-4 z-10 mr-4 mt-4 inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-xs transition-colors hover:border-black hover:bg-black hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="space-y-5 p-5 sm:space-y-6 sm:p-8">
                {{-- 1. Profile Picture, 2. Name, 3. Title --}}
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div data-modal-avatar class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-light shadow-xs sm:h-28 sm:w-28"></div>
                    <div class="min-w-0 pr-8">
                        <h2 id="team-modal-name" data-modal-name class="font-display text-2xl font-extrabold text-brand-navy sm:text-3xl"></h2>
                        <p data-modal-title class="mt-1 text-sm font-semibold text-brand-primary sm:text-base"></p>
                    </div>
                </div>

                {{-- 4. Description --}}
                <div class="rounded-2xl border border-surface-border bg-surface-light/60 p-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-brand-navy">About</h3>
                    <p data-modal-description class="mt-2 whitespace-pre-line text-sm leading-[1.75] text-slate-600"></p>
                </div>

                {{-- 5. Intro Video Card --}}
                <div class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-navy">Intro Video</h3>
                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Introduction</span>
                    </div>
                    <div data-modal-video class="overflow-hidden rounded-xl border border-surface-border bg-surface-light"></div>
                </div>

                {{-- 6. Portfolio Projects Section (Before Client Reviews) --}}
                <div data-modal-portfolio-section class="hidden rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-navy">Portfolio</h3>
                    </div>
                    <div data-modal-portfolio></div>
                </div>

                {{-- 7. Auto-Scrolling Reviews Section from Reviews Page --}}
                <div class="rounded-2xl border border-surface-border bg-surface-light/60 p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-navy">Client Reviews</h3>
                        <a href="{{ route('reviews') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-primary hover:text-black">
                            <span>View All Reviews</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div data-modal-reviews></div>
                </div>
            </div>
        </div>
    </div>

    @php
        $serializedReviews = $clientReviews->map(fn ($r) => [
            'id' => $r->id,
            'rating' => (int) $r->rating,
            'quote' => $r->quote,
            'client_name' => $r->client_name,
            'company' => $r->company,
        ])->values();
    @endphp

    <script>
        (() => {
            const members = @json($teamMembers->values());
            const allReviews = @json($serializedReviews);
            const modal = document.querySelector('[data-team-modal]');
            if (!modal || !members.length) return;

            const avatarEl = modal.querySelector('[data-modal-avatar]');
            const nameEl = modal.querySelector('[data-modal-name]');
            const titleEl = modal.querySelector('[data-modal-title]');
            const descEl = modal.querySelector('[data-modal-description]');
            const videoEl = modal.querySelector('[data-modal-video]');
            const portfolioSectionEl = modal.querySelector('[data-modal-portfolio-section]');
            const portfolioEl = modal.querySelector('[data-modal-portfolio]');
            const reviewsEl = modal.querySelector('[data-modal-reviews]');
            const closeBtn = modal.querySelector('[data-team-modal-close]');

            const escapeHtml = (str) => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            const renderReviewCard = (r) => {
                const stars = '★'.repeat(Math.max(1, Math.min(5, Number(r.rating) || 5)));
                return `
                    <div class="w-[230px] shrink-0 rounded-xl border border-surface-border bg-white p-4 shadow-2xs transition-colors hover:border-brand-primary/50 sm:w-[300px]">
                        <div class="text-xs tracking-wider text-amber-500">${stars}</div>
                        <p class="mt-2 line-clamp-4 text-xs leading-relaxed text-slate-600 hover:line-clamp-none">&ldquo;${escapeHtml(r.quote)}&rdquo;</p>
                        <div class="mt-3 border-t border-surface-border pt-2.5">
                            <p class="text-xs font-bold text-brand-navy">${escapeHtml(r.client_name)}</p>
                            ${r.company ? `<p class="text-[11px] text-slate-500">${escapeHtml(r.company)}</p>` : ''}
                        </div>
                    </div>
                `;
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                videoEl.innerHTML = '';
            };

            const openModal = (index) => {
                const m = members[index];
                if (!m) return;

                if (m.photo) {
                    avatarEl.innerHTML = `<img src="${m.photo}" alt="${m.name}" class="h-full w-full object-cover object-top">`;
                } else {
                    avatarEl.innerHTML = `<div class="bg-brand-gradient flex h-full w-full items-center justify-center font-display text-2xl font-extrabold text-white">${m.monogram || 'WM'}</div>`;
                }

                nameEl.textContent = m.name || '';
                titleEl.textContent = m.profile_title || m.designation || '';
                descEl.textContent = m.profile_description || '';

                if (m.intro_video_embed) {
                    const sep = m.intro_video_embed.includes('?') ? '&' : '?';
                    videoEl.innerHTML = `<iframe src="${m.intro_video_embed}${sep}autoplay=1" title="${m.name} intro video" class="aspect-video w-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
                } else if (m.intro_video_url) {
                    videoEl.innerHTML = `<video src="${m.intro_video_url}" autoplay loop playsinline controls class="aspect-video w-full bg-black"></video>`;
                    const vid = videoEl.querySelector('video');
                    if (vid) {
                        vid.muted = false;
                        vid.volume = 1;
                        vid.play().catch(() => {
                            vid.muted = true;
                            vid.play().catch(() => {});
                        });
                    }
                } else {
                    videoEl.innerHTML = `<div class="flex aspect-video w-full flex-col items-center justify-center px-4 text-center text-slate-500"><svg class="h-9 w-9 text-brand-primary/60" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" /></svg><p class="mt-2 text-xs font-medium">Intro video will be added soon.</p></div>`;
                }

                const memberProjects = Array.isArray(m.portfolio_projects) ? m.portfolio_projects : [];
                if (memberProjects.length > 0 && portfolioSectionEl && portfolioEl) {
                    const isSingle = memberProjects.length === 1;
                    const projCards = memberProjects.map((proj) => {
                        const blocks = Array.isArray(proj.content_blocks) ? proj.content_blocks : [];
                        const firstImgBlock = blocks.find((b) => b.type === 'image' && b.url);
                        const cover = firstImgBlock ? firstImgBlock.url : (Array.isArray(proj.images) && proj.images.length > 0 ? proj.images[0] : null);
                        const firstLinkBlock = blocks.find((b) => b.type === 'link' && b.value);
                        const linkUrl = proj.url || (firstLinkBlock ? firstLinkBlock.value : '');
                        const firstFileBlock = blocks.find((b) => b.type === 'file' && b.url);
                        const skills = Array.isArray(proj.skills) ? proj.skills : [];
                        return `
                            <div class="${isSingle ? 'mx-auto w-full max-w-md' : 'w-full'} overflow-hidden rounded-2xl border border-surface-border bg-white shadow-xs transition-all duration-200 hover:border-brand-primary/40 hover:shadow-md">
                                ${cover ? `<div class="aspect-[16/10] w-full overflow-hidden border-b border-surface-border bg-surface-light"><img src="${escapeHtml(cover)}" alt="${escapeHtml(proj.title)}" class="h-full w-full object-cover"></div>` : ''}
                                <div class="p-4 sm:p-5">
                                    <h4 class="font-display text-base font-bold text-brand-navy">${escapeHtml(proj.title)}</h4>
                                    ${proj.role ? `<p class="mt-0.5 text-xs font-semibold text-brand-primary">${escapeHtml(proj.role)}</p>` : ''}
                                    ${proj.description ? `<p class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600">${escapeHtml(proj.description)}</p>` : ''}
                                    ${skills.length > 0 ? `<div class="mt-3 flex flex-wrap gap-1.5">${skills.slice(0, 4).map((s) => `<span class="rounded-full border border-surface-border bg-surface-light px-2.5 py-0.5 text-[11px] font-medium text-brand-navy">${escapeHtml(s)}</span>`).join('')}</div>` : ''}
                                    ${(linkUrl || firstFileBlock) ? `<div class="mt-4 flex flex-wrap items-center gap-2.5 border-t border-surface-border pt-3">
                                        ${linkUrl ? `<a href="${escapeHtml(linkUrl)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full bg-brand-primary px-3 py-1 text-[11px] font-semibold text-white transition-colors hover:bg-black"><span>View Project</span><span aria-hidden="true">&rarr;</span></a>` : ''}
                                        ${firstFileBlock ? `<a href="${escapeHtml(firstFileBlock.url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full border border-surface-border bg-white px-3 py-1 text-[11px] font-semibold text-brand-navy transition-colors hover:border-brand-primary hover:text-brand-primary"><span>View Attachment</span></a>` : ''}
                                    </div>` : ''}
                                </div>
                            </div>
                        `;
                    }).join('');
                    portfolioEl.innerHTML = isSingle
                        ? `<div class="flex justify-center">${projCards}</div>`
                        : `<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">${projCards}</div>`;
                    portfolioSectionEl.classList.remove('hidden');
                } else if (portfolioSectionEl && portfolioEl) {
                    portfolioEl.innerHTML = '';
                    portfolioSectionEl.classList.add('hidden');
                }

                const selectedIds = Array.isArray(m.review_ids) ? m.review_ids.map(Number) : [];
                const memberReviews = selectedIds.length > 0
                    ? allReviews.filter((r) => selectedIds.includes(Number(r.id)))
                    : allReviews;

                if (memberReviews.length > 2) {
                    const cardsHtml = memberReviews.map(renderReviewCard).join('');
                    reviewsEl.innerHTML = `
                        <div class="marquee-wrapper overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_4%,black_96%,transparent)]">
                            <div data-review-track class="animate-marquee items-stretch" style="animation: marquee-scroll 22s linear infinite;">
                                <div class="flex shrink-0 items-stretch gap-4 pr-4">${cardsHtml}</div>
                                <div data-marquee-clone class="flex shrink-0 items-stretch gap-4 pr-4" aria-hidden="true">${cardsHtml}</div>
                            </div>
                        </div>
                    `;

                    const wrapper = reviewsEl.querySelector('.marquee-wrapper');
                    const track = reviewsEl.querySelector('[data-review-track]');
                    wrapper?.addEventListener('mouseenter', () => {
                        if (track) track.style.animationPlayState = 'paused';
                    });
                    wrapper?.addEventListener('mouseleave', () => {
                        if (track) track.style.animationPlayState = 'running';
                    });
                } else if (memberReviews.length > 0) {
                    const cardsHtml = memberReviews.map(renderReviewCard).join('');
                    reviewsEl.innerHTML = `
                        <div class="flex flex-wrap items-stretch gap-4">${cardsHtml}</div>
                    `;
                } else {
                    reviewsEl.innerHTML = `<p class="text-xs text-slate-500">Client reviews will appear here as they are published.</p>`;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            };

            document.querySelectorAll('[data-team-card]').forEach((card) => {
                card.addEventListener('click', () => {
                    openModal(Number(card.getAttribute('data-member-index')));
                });
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openModal(Number(card.getAttribute('data-member-index')));
                    }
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
</section>
