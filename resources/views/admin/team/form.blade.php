@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' Team Member — WeMailers Admin')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' Team Member')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.team.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">
            &larr; Back to Team
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.team.update', $member) : route('admin.team.store') }}"
        enctype="multipart/form-data"
        class="max-w-2xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8"
    >
        @csrf
        @if ($isEdit)
            @method('PATCH')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-semibold text-brand-navy">Full Name *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $member->name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="designation" class="block text-sm font-semibold text-brand-navy">Title *</label>
                <input id="designation" name="designation" type="text" value="{{ old('designation', $member->designation) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('designation') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="monogram" class="block text-sm font-semibold text-brand-navy">Monogram *</label>
                <input id="monogram" name="monogram" type="text" maxlength="4" value="{{ old('monogram', $member->monogram ?: 'WM') }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm uppercase text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('monogram') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-brand-navy">Sort Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="1" value="{{ old('sort_order', $member->sort_order ?? 1) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('sort_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-end pb-2.5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active)) class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    <span>Visible on website</span>
                </label>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="linkedin_url" class="block text-sm font-semibold text-brand-navy">LinkedIn URL (optional)</label>
                <input id="linkedin_url" name="linkedin_url" type="url" value="{{ old('linkedin_url', $member->linkedin_url) }}" placeholder="https://linkedin.com/in/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('linkedin_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="figma_url" class="block text-sm font-semibold text-brand-navy">Figma URL (optional)</label>
                <input id="figma_url" name="figma_url" type="url" value="{{ old('figma_url', $member->figma_url) }}" placeholder="https://figma.com/@..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('figma_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="upwork_url" class="block text-sm font-semibold text-brand-navy">Upwork URL (optional)</label>
                <input id="upwork_url" name="upwork_url" type="url" value="{{ old('upwork_url', $member->upwork_url) }}" placeholder="https://www.upwork.com/freelancers/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('upwork_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="fiverr_url" class="block text-sm font-semibold text-brand-navy">Fiverr URL (optional)</label>
                <input id="fiverr_url" name="fiverr_url" type="url" value="{{ old('fiverr_url', $member->fiverr_url) }}" placeholder="https://www.fiverr.com/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('fiverr_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="photo" class="block text-sm font-semibold text-brand-navy">Profile Picture (PNG, JPG, JPEG, WebP)</label>
            <div class="mt-2 flex flex-wrap items-center gap-4">
                @if ($isEdit && $member->resolvedPhotoUrl())
                    <img src="{{ $member->resolvedPhotoUrl() }}" alt="{{ $member->name }}" class="h-14 w-14 shrink-0 rounded-xl object-cover object-top ring-1 ring-black/10">
                @endif
                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept="image/*,.png,.jpg,.jpeg,.webp"
                    class="block w-full max-w-md cursor-pointer rounded-xl border border-surface-border bg-white p-2 text-xs text-gray-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-navy file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-primary"
                >
            </div>
            @error('photo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div id="profile-details" class="scroll-mt-8 space-y-4 rounded-2xl border border-surface-border bg-surface-light/60 p-5">
            <div>
                <h2 class="font-display text-base font-bold text-brand-navy">Individual Popup Profile</h2>
                <p class="mt-0.5 text-xs text-gray-500">
                    Shown when visitors click on this member card on the Our Team page. Verified client reviews from the Reviews page are included automatically.
                </p>
            </div>

            <div>
                <label for="profile_title" class="block text-sm font-semibold text-brand-navy">Profile Title / Headline</label>
                <input
                    id="profile_title"
                    name="profile_title"
                    type="text"
                    value="{{ old('profile_title', $member->profile_title) }}"
                    placeholder="e.g. Email Marketing Manager | Klaviyo, Brevo, Mailchimp & Instantly.io"
                    class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                >
                @error('profile_title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="profile_description" class="block text-sm font-semibold text-brand-navy">Profile Description</label>
                <textarea
                    id="profile_description"
                    name="profile_description"
                    rows="4"
                    placeholder="Write a detailed overview of experience, specialties, and client results..."
                    class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                >{{ old('profile_description', $member->profile_description) }}</textarea>
                @error('profile_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="intro_video" class="block text-sm font-semibold text-brand-navy">Upload Intro Video (MP4, WebM, MOV)</label>
                <input
                    id="intro_video"
                    name="intro_video"
                    type="file"
                    accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov"
                    class="mt-2 block w-full cursor-pointer rounded-xl border border-surface-border bg-white p-2 text-xs text-gray-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-primary file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-primary-hover"
                >
                @error('intro_video') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            @if ($isEdit && $member->intro_video_url)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-surface-border bg-white px-4 py-2.5 text-xs">
                    <span class="truncate text-gray-600">Current video: <strong>{{ $member->intro_video_url }}</strong></span>
                    <label class="inline-flex items-center gap-1.5 font-semibold text-rose-600">
                        <input type="checkbox" name="remove_intro_video" value="1" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                        <span>Remove Intro Video</span>
                    </label>
                </div>
            @endif

            @php
                $existingPortfolioProjects = old('portfolio_projects', $member->portfolio_projects ?? []);
                if (! is_array($existingPortfolioProjects)) {
                    $existingPortfolioProjects = [];
                }
            @endphp

            {{-- Portfolio Projects for Popup Profile (Upwork-Style) --}}
            <div class="border-t border-surface-border pt-4" data-team-portfolio-builder>
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-sm font-semibold text-brand-navy">Portfolio Projects for Popup Profile</label>
                        <p class="text-xs text-gray-500">Add portfolio projects (title, role, description, skills, and project images) shown above Client Reviews.</p>
                    </div>
                    <button
                        type="button"
                        data-add-team-project
                        class="rounded-lg bg-brand-primary px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-primary-hover"
                    >
                        + Add Portfolio Project
                    </button>
                </div>

                <div class="space-y-3" data-team-projects-container>
                    @foreach ($existingPortfolioProjects as $pIdx => $proj)
                        <div class="rounded-xl border border-surface-border bg-white p-4 shadow-2xs" data-team-project-card>
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-brand-primary/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-brand-primary">Portfolio Project</span>
                                <button type="button" data-remove-team-project class="rounded border border-rose-200 px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Remove</button>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy">Project title *</label>
                                <input type="text" data-pfield="title" name="portfolio_projects[{{ $pIdx }}][title]" value="{{ $proj['title'] ?? '' }}" placeholder="Enter a brief but descriptive title." required class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                            </div>

                            <div class="mt-3 grid gap-4 lg:grid-cols-12">
                                {{-- Left: Role, Description, Skills --}}
                                <div class="space-y-3 lg:col-span-5">
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-navy">Your role (optional)</label>
                                        <input type="text" data-pfield="role" name="portfolio_projects[{{ $pIdx }}][role]" value="{{ $proj['role'] ?? '' }}" placeholder="e.g. Email Marketing Manager" class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-navy">Project description *</label>
                                        <textarea data-pfield="description" name="portfolio_projects[{{ $pIdx }}][description]" rows="3" placeholder="Briefly describe the project's goals, your solution and the impact you made here." class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">{{ $proj['description'] ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-navy">Skills and deliverables *</label>
                                        <input type="text" data-pfield="skills" name="portfolio_projects[{{ $pIdx }}][skills]" value="{{ is_array($proj['skills'] ?? null) ? implode(', ', $proj['skills']) : ($proj['skills'] ?? '') }}" placeholder="e.g. Klaviyo, Email Automation, Copywriting" class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                                    </div>
                                </div>

                                {{-- Right: Upwork-Style Dashed "Add content" Box --}}
                                <div class="lg:col-span-7">
                                    <div class="flex h-full flex-col justify-between rounded-xl border-2 border-dashed border-emerald-500/45 bg-surface-light/40 p-4">
                                        <div class="flex flex-col items-center justify-center py-3 text-center">
                                            <div class="flex flex-wrap items-center justify-center gap-2">
                                                <button type="button" data-add-content="image" title="Add Image" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                                </button>
                                                <button type="button" data-add-content="video" title="Add Video" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                                </button>
                                                <button type="button" data-add-content="text" title="Add Text" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                                    <span class="font-serif text-sm font-bold">T</span>
                                                </button>
                                                <button type="button" data-add-content="link" title="Add Link" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" /></svg>
                                                </button>
                                                <button type="button" data-add-content="file" title="Add Document (PDF)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                                </button>
                                            </div>
                                            <p class="mt-2 text-xs font-semibold text-brand-navy">Add content</p>
                                        </div>

                                        <div class="mt-2 space-y-2.5" data-content-blocks-container>
                                            @foreach ($proj['content_blocks'] ?? [] as $bIdx => $cBlock)
                                                @php $bType = $cBlock['type'] ?? ''; @endphp
                                                <div class="rounded-lg border border-surface-border bg-white p-2.5 text-xs" data-content-block>
                                                    <input type="hidden" data-cfield="type" name="portfolio_projects[{{ $pIdx }}][content_blocks][{{ $bIdx }}][type]" value="{{ $bType }}">
                                                    <div class="mb-1.5 flex items-center justify-between">
                                                        <span class="font-bold uppercase tracking-wider text-brand-primary">{{ $bType }}</span>
                                                        <button type="button" data-remove-content-block class="font-semibold text-rose-600 hover:underline">Remove</button>
                                                    </div>
                                                    @if ($bType === 'text')
                                                        <textarea data-cfield="value" name="portfolio_projects[{{ $pIdx }}][content_blocks][{{ $bIdx }}][value]" rows="2" placeholder="Add project details..." class="block w-full rounded border border-surface-border px-2.5 py-1.5 text-xs">{{ $cBlock['value'] ?? '' }}</textarea>
                                                    @elseif ($bType === 'link')
                                                        <input type="url" data-cfield="value" name="portfolio_projects[{{ $pIdx }}][content_blocks][{{ $bIdx }}][value]" value="{{ $cBlock['value'] ?? '' }}" placeholder="https://..." class="block w-full rounded border border-surface-border px-2.5 py-1.5 text-xs">
                                                    @else
                                                        @php $exPath = $cBlock['path'] ?? ($cBlock['existing_path'] ?? ''); @endphp
                                                        <input type="hidden" data-cfield="existing_path" name="portfolio_projects[{{ $pIdx }}][content_blocks][{{ $bIdx }}][existing_path]" value="{{ $exPath }}">
                                                        @if ($exPath !== '')
                                                            @if ($bType === 'image')
                                                                <img src="{{ str_starts_with($exPath, 'http') ? $exPath : asset($exPath) }}" alt="Content image" class="mb-2 max-h-28 w-full rounded object-cover">
                                                            @else
                                                                <p class="mb-1.5 truncate text-[11px] text-gray-600">Current: <strong>{{ $exPath }}</strong></p>
                                                            @endif
                                                        @endif
                                                        <div class="flex items-center gap-2.5 rounded-lg border border-surface-border bg-white p-1" data-custom-file-wrap>
                                                            <label class="inline-flex shrink-0 cursor-pointer items-center rounded-md bg-brand-navy px-2.5 py-1 text-[11px] font-semibold text-white transition-colors hover:bg-brand-primary">
                                                                <span>Choose File</span>
                                                                <input type="file" data-cfield="file" name="portfolio_projects[{{ $pIdx }}][content_blocks][{{ $bIdx }}][file]" accept="{{ $bType === 'image' ? 'image/*' : ($bType === 'video' ? 'video/*' : '.pdf,.doc,.docx') }}" class="sr-only" onchange="this.closest('[data-custom-file-wrap]').querySelector('[data-file-label]').textContent = this.files[0]?.name || 'No file chosen'">
                                                            </label>
                                                            <span data-file-label class="truncate text-[11px] text-gray-500">No file chosen</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @php
                $selectedReviewIds = collect(old('review_ids', $member->review_ids ?? []))->map(fn ($id) => (int) $id)->all();
            @endphp

            <div class="border-t border-surface-border pt-4">
                <div class="mb-2.5 flex items-center justify-between gap-2">
                    <div>
                        <label class="block text-sm font-semibold text-brand-navy">Client Reviews for Popup Profile</label>
                        <p class="text-xs text-gray-500">Check the reviews from the Reviews page you want to show in this member's popup. Leave unchecked to show all.</p>
                    </div>
                </div>

                @if ($reviews->isNotEmpty())
                    <div class="max-h-64 space-y-2 overflow-y-auto rounded-xl border border-surface-border bg-white p-3">
                        @foreach ($reviews as $review)
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-transparent p-2 transition-colors hover:border-surface-border hover:bg-surface-light/60">
                                <input
                                    type="checkbox"
                                    name="review_ids[]"
                                    value="{{ $review->id }}"
                                    @checked(in_array((int) $review->id, $selectedReviewIds, true))
                                    class="mt-0.5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary"
                                >
                                <div class="min-w-0 flex-1 text-xs">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-brand-navy">{{ $review->client_name }}</span>
                                        @if ($review->company)
                                            <span class="text-gray-500">&middot; {{ $review->company }}</span>
                                        @endif
                                        <span class="font-semibold text-amber-500">{{ str_repeat('★', (int) $review->rating) }}</span>
                                    </div>
                                    <p class="mt-0.5 line-clamp-2 text-gray-600">&ldquo;{{ $review->quote }}&rdquo;</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl border border-surface-border bg-white px-4 py-3 text-xs text-gray-500">
                        No published reviews yet. Add reviews in Client Reviews to select them here.
                    </p>
                @endif
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Member' : 'Create Member' }}
            </button>
        </div>
    </form>

    <script>
        (() => {
            const builder = document.querySelector('[data-team-portfolio-builder]');
            if (!builder) return;

            const container = builder.querySelector('[data-team-projects-container]');
            const addBtn = builder.querySelector('[data-add-team-project]');

            const reindex = () => {
                container.querySelectorAll('[data-team-project-card]').forEach((card, idx) => {
                    card.querySelectorAll('[data-pfield]').forEach((el) => {
                        el.setAttribute('name', `portfolio_projects[${idx}][${el.getAttribute('data-pfield')}]`);
                    });
                    card.querySelectorAll('[data-content-block]').forEach((block, bIdx) => {
                        block.querySelectorAll('[data-cfield]').forEach((el) => {
                            el.setAttribute('name', `portfolio_projects[${idx}][content_blocks][${bIdx}][${el.getAttribute('data-cfield')}]`);
                        });
                    });
                });
            };

            const createContentBlock = (type) => {
                const block = document.createElement('div');
                block.className = 'rounded-lg border border-surface-border bg-white p-2.5 text-xs';
                block.setAttribute('data-content-block', '');
                let bodyHtml = '';
                if (type === 'text') {
                    bodyHtml = `<textarea data-cfield="value" rows="2" placeholder="Add project details..." class="block w-full rounded border border-surface-border px-2.5 py-1.5 text-xs"></textarea>`;
                } else if (type === 'link') {
                    bodyHtml = `<input type="url" data-cfield="value" placeholder="https://..." class="block w-full rounded border border-surface-border px-2.5 py-1.5 text-xs">`;
                } else {
                    const accept = type === 'image' ? 'image/*' : (type === 'video' ? 'video/*' : '.pdf,.doc,.docx');
                    bodyHtml = `
                        <input type="hidden" data-cfield="existing_path" value="">
                        <div class="flex items-center gap-2.5 rounded-lg border border-surface-border bg-white p-1" data-custom-file-wrap>
                            <label class="inline-flex shrink-0 cursor-pointer items-center rounded-md bg-brand-navy px-2.5 py-1 text-[11px] font-semibold text-white transition-colors hover:bg-brand-primary">
                                <span>Choose File</span>
                                <input type="file" data-cfield="file" accept="${accept}" class="sr-only" onchange="this.closest('[data-custom-file-wrap]').querySelector('[data-file-label]').textContent = this.files[0]?.name || 'No file chosen'">
                            </label>
                            <span data-file-label class="truncate text-[11px] text-gray-500">No file chosen</span>
                        </div>
                    `;
                }
                block.innerHTML = `
                    <input type="hidden" data-cfield="type" value="${type}">
                    <div class="mb-1.5 flex items-center justify-between">
                        <span class="font-bold uppercase tracking-wider text-brand-primary">${type}</span>
                        <button type="button" data-remove-content-block class="font-semibold text-rose-600 hover:underline">Remove</button>
                    </div>
                    ${bodyHtml}
                `;
                block.querySelector('[data-remove-content-block]')?.addEventListener('click', () => {
                    block.remove();
                    reindex();
                });
                return block;
            };

            const attachCardEvents = (card) => {
                card.querySelector('[data-remove-team-project]')?.addEventListener('click', () => {
                    card.remove();
                    reindex();
                });

                card.querySelectorAll('[data-remove-content-block]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        btn.closest('[data-content-block]')?.remove();
                        reindex();
                    });
                });

                const blocksContainer = card.querySelector('[data-content-blocks-container]');
                card.querySelectorAll('[data-add-content]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const type = btn.getAttribute('data-add-content');
                        blocksContainer?.appendChild(createContentBlock(type));
                        reindex();
                    });
                });
            };

            container.querySelectorAll('[data-team-project-card]').forEach(attachCardEvents);

            addBtn?.addEventListener('click', () => {
                const card = document.createElement('div');
                card.className = 'rounded-xl border border-surface-border bg-white p-4 shadow-2xs';
                card.setAttribute('data-team-project-card', '');
                card.innerHTML = `
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-md bg-brand-primary/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-brand-primary">Portfolio Project</span>
                        <button type="button" data-remove-team-project class="rounded border border-rose-200 px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Remove</button>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy">Project title *</label>
                        <input type="text" data-pfield="title" placeholder="Enter a brief but descriptive title." required class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                    </div>
                    <div class="mt-3 grid gap-4 lg:grid-cols-12">
                        <div class="space-y-3 lg:col-span-5">
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy">Your role (optional)</label>
                                <input type="text" data-pfield="role" placeholder="e.g. Email Marketing Manager" class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy">Project description *</label>
                                <textarea data-pfield="description" rows="3" placeholder="Briefly describe the project's goals, your solution and the impact you made here." class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy">Skills and deliverables *</label>
                                <input type="text" data-pfield="skills" placeholder="e.g. Klaviyo, Email Automation, Copywriting" class="mt-1 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                            </div>
                        </div>
                        <div class="lg:col-span-7">
                            <div class="flex h-full flex-col justify-between rounded-xl border-2 border-dashed border-emerald-500/45 bg-surface-light/40 p-4">
                                <div class="flex flex-col items-center justify-center py-3 text-center">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <button type="button" data-add-content="image" title="Add Image" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                        </button>
                                        <button type="button" data-add-content="video" title="Add Video" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                        </button>
                                        <button type="button" data-add-content="text" title="Add Text" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                            <span class="font-serif text-sm font-bold">T</span>
                                        </button>
                                        <button type="button" data-add-content="link" title="Add Link" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" /></svg>
                                        </button>
                                        <button type="button" data-add-content="file" title="Add Document (PDF)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-surface-border bg-white text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:bg-brand-primary hover:text-white">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                        </button>
                                    </div>
                                    <p class="mt-2 text-xs font-semibold text-brand-navy">Add content</p>
                                </div>
                                <div class="mt-2 space-y-2.5" data-content-blocks-container></div>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
                attachCardEvents(card);
                reindex();
            });

            reindex();
        })();
    </script>
@endsection
