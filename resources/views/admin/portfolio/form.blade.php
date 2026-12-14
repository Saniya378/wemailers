@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Portfolio Project' : 'Add Portfolio Project') . ' — WeMailers Admin')
@section('heading', $isEdit ? 'Edit Portfolio Project' : 'Add Portfolio Project')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Portfolio</a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.portfolio.update', $item) : route('admin.portfolio.store') }}"
        enctype="multipart/form-data"
        class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8"
        data-portfolio-form
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block text-sm font-semibold text-brand-navy">Project Title *</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $item->title) }}" placeholder="e.g. SaaS Lifecycle Email Overhaul" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="platform" class="block text-sm font-semibold text-brand-navy">Platform *</label>
                <select id="platform" name="platform" required class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ($platforms as $platformOption)
                        <option value="{{ $platformOption }}" @selected(old('platform', $item->platform) === $platformOption)>{{ $platformOption }}</option>
                    @endforeach
                </select>
                @error('platform')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="team_member_id" class="block text-sm font-semibold text-brand-navy">Completed By (Team Member)</label>
                <select id="team_member_id" name="team_member_id" class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Select team member (optional)</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((int) old('team_member_id', $item->team_member_id) === $member->id)>
                            {{ $member->name }} ({{ $member->designation }})
                        </option>
                    @endforeach
                </select>
                @error('team_member_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-brand-navy">Case Study / Service Category *</label>
                <input
                    id="category"
                    name="category"
                    type="text"
                    list="portfolio-categories"
                    required
                    value="{{ old('category', $item->category) }}"
                    placeholder="e.g. Email Automation"
                    class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                >
                <datalist id="portfolio-categories">
                    @foreach ($categories as $catOption)
                        <option value="{{ $catOption }}">
                    @endforeach
                </datalist>
                @error('category')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="business_name" class="block text-sm font-semibold text-brand-navy">Business Name (optional)</label>
                <input id="business_name" name="business_name" type="text" value="{{ old('business_name', $item->business_name) }}" placeholder="e.g. Northstar SaaS / Acme Commerce" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('business_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="summary" class="block text-sm font-semibold text-brand-navy">Project Summary *</label>
            <textarea id="summary" name="summary" rows="4" required placeholder="Describe the project scope, solution, and deliverables..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('summary', $item->summary) }}</textarea>
            @error('summary')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="project_url" class="block text-sm font-semibold text-brand-navy">Project / Platform Link (URL)</label>
                <input id="project_url" name="project_url" type="url" value="{{ old('project_url', $item->project_url) }}" placeholder="https://www.upwork.com/... or https://www.fiverr.com/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('project_url')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-brand-navy">Sort Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $item->sort_order) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-brand-navy">Project Thumbnail (PNG, JPG, JPEG, WEBP — optional)</label>
            <div class="mt-2 flex flex-wrap items-center gap-4">
                @if ($isEdit && $item->imageUrl())
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-14 w-22 shrink-0 rounded-xl object-cover ring-1 ring-black/10">
                @endif
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/*,.png,.jpg,.jpeg,.webp"
                    class="block w-full max-w-md cursor-pointer rounded-xl border border-surface-border bg-white p-2 text-xs text-gray-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-navy file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-primary"
                >
            </div>
            @error('image')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-2xl border border-surface-border bg-surface-light/60 p-5" data-case-study-builder>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-base font-bold text-brand-navy">Case Study Builder (Behance-Style)</h2>
                    <p class="mt-0.5 text-xs text-gray-500">
                        Stack text sections and high-resolution images in order to build the full Case Study page.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        data-add-text-block
                        class="rounded-lg border border-surface-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy shadow-2xs transition-colors hover:border-brand-primary hover:text-brand-primary"
                    >
                        + Add Text Section
                    </button>
                    <button
                        type="button"
                        data-add-image-block
                        class="rounded-lg bg-brand-primary px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-primary-hover"
                    >
                        + Add Image
                    </button>
                </div>
            </div>

            <div class="mt-4">
                <label for="case_study_tools" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                    Tools &amp; Platforms Used (comma-separated, optional)
                </label>
                <input
                    id="case_study_tools"
                    name="case_study_tools"
                    type="text"
                    value="{{ old('case_study_tools', $item->case_study_tools) }}"
                    placeholder="e.g. Klaviyo, HubSpot, SPF/DKIM/DMARC, Figma"
                    class="mt-1.5 block w-full rounded-xl border border-surface-border bg-white px-4 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                >
            </div>

            @php
                $existingBlocks = old('case_study_blocks', $item->case_study_blocks ?? []);
                if (! is_array($existingBlocks)) {
                    $existingBlocks = [];
                }
            @endphp

            <div class="mt-4 space-y-3" data-blocks-container>
                @foreach ($existingBlocks as $idx => $block)
                    @if (($block['type'] ?? '') === 'text')
                        <div class="rounded-xl border border-surface-border bg-white p-4 shadow-2xs" data-block-card data-block-type="text">
                            <input type="hidden" data-field="type" name="case_study_blocks[{{ $idx }}][type]" value="text">
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-brand-primary/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-brand-primary">Text Section</span>
                                <div class="flex items-center gap-1.5 text-xs">
                                    <button type="button" data-move-up class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↑</button>
                                    <button type="button" data-move-down class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↓</button>
                                    <button type="button" data-remove-block class="rounded border border-rose-200 px-2 py-1 font-medium text-rose-600 hover:bg-rose-50">Remove</button>
                                </div>
                            </div>
                            <input
                                type="text"
                                data-field="heading"
                                name="case_study_blocks[{{ $idx }}][heading]"
                                value="{{ $block['heading'] ?? '' }}"
                                placeholder="Section Heading (e.g. The Challenge, Automation Architecture, Results)"
                                class="block w-full rounded-lg border border-surface-border px-3 py-2 text-sm font-semibold text-brand-navy focus:border-brand-primary focus:outline-none"
                            >
                            <textarea
                                data-field="body"
                                name="case_study_blocks[{{ $idx }}][body]"
                                rows="3"
                                placeholder="Write the case study details for this section..."
                                class="mt-2.5 block w-full rounded-lg border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                            >{{ $block['body'] ?? '' }}</textarea>
                        </div>
                    @elseif (($block['type'] ?? '') === 'image')
                        @php $existingImg = $block['image_path'] ?? ($block['existing_image'] ?? ''); @endphp
                        <div class="rounded-xl border border-surface-border bg-white p-4 shadow-2xs" data-block-card data-block-type="image">
                            <input type="hidden" data-field="type" name="case_study_blocks[{{ $idx }}][type]" value="image">
                            <input type="hidden" data-field="existing_image" name="case_study_blocks[{{ $idx }}][existing_image]" value="{{ $existingImg }}">
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-amber-800">Image Block</span>
                                <div class="flex items-center gap-1.5 text-xs">
                                    <button type="button" data-move-up class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↑</button>
                                    <button type="button" data-move-down class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↓</button>
                                    <button type="button" data-remove-block class="rounded border border-rose-200 px-2 py-1 font-medium text-rose-600 hover:bg-rose-50">Remove</button>
                                </div>
                            </div>
                            @if ($existingImg !== '')
                                <img src="{{ asset($existingImg) }}" alt="Case study block image" class="mb-3 max-h-48 w-full rounded-lg border border-surface-border object-cover">
                            @endif
                            <input
                                type="file"
                                data-field="image"
                                name="case_study_blocks[{{ $idx }}][image]"
                                accept="image/*,.png,.jpg,.jpeg,.webp"
                                class="block w-full cursor-pointer rounded-lg border border-surface-border bg-white p-1.5 text-xs text-gray-600 file:mr-3 file:cursor-pointer file:rounded file:border-0 file:bg-brand-navy file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                            >
                            <input
                                type="text"
                                data-field="caption"
                                name="case_study_blocks[{{ $idx }}][caption]"
                                value="{{ $block['caption'] ?? '' }}"
                                placeholder="Image caption (optional)"
                                class="mt-2.5 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none"
                            >
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm font-medium text-brand-navy">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published)) class="h-4 w-4 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
            <span>Published on public Portfolio page</span>
        </label>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Project' : 'Save Project' }}
            </button>
        </div>
    </form>

    <script>
        (() => {
            const builder = document.querySelector('[data-case-study-builder]');
            if (!builder) return;

            const container = builder.querySelector('[data-blocks-container]');
            const addTextBtn = builder.querySelector('[data-add-text-block]');
            const addImageBtn = builder.querySelector('[data-add-image-block]');

            const reindexBlocks = () => {
                container.querySelectorAll('[data-block-card]').forEach((card, index) => {
                    card.querySelectorAll('[data-field]').forEach((el) => {
                        const field = el.getAttribute('data-field');
                        el.setAttribute('name', `case_study_blocks[${index}][${field}]`);
                    });
                });
            };

            const attachCardEvents = (card) => {
                card.querySelector('[data-move-up]')?.addEventListener('click', () => {
                    const prev = card.previousElementSibling;
                    if (prev) {
                        container.insertBefore(card, prev);
                        reindexBlocks();
                    }
                });

                card.querySelector('[data-move-down]')?.addEventListener('click', () => {
                    const next = card.nextElementSibling;
                    if (next) {
                        container.insertBefore(next, card);
                        reindexBlocks();
                    }
                });

                card.querySelector('[data-remove-block]')?.addEventListener('click', () => {
                    card.remove();
                    reindexBlocks();
                });

                const fileInput = card.querySelector('input[type="file"][data-field="image"]');
                fileInput?.addEventListener('change', () => {
                    const file = fileInput.files?.[0];
                    if (!file) return;
                    let preview = card.querySelector('img[data-block-preview]');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.setAttribute('data-block-preview', '');
                        preview.className = 'mb-3 max-h-48 w-full rounded-lg border border-surface-border object-cover';
                        fileInput.parentNode.insertBefore(preview, fileInput);
                    }
                    preview.src = URL.createObjectURL(file);
                    preview.onload = () => URL.revokeObjectURL(preview.src);
                });
            };

            container.querySelectorAll('[data-block-card]').forEach(attachCardEvents);

            addTextBtn?.addEventListener('click', () => {
                const card = document.createElement('div');
                card.className = 'rounded-xl border border-surface-border bg-white p-4 shadow-2xs';
                card.setAttribute('data-block-card', '');
                card.setAttribute('data-block-type', 'text');
                card.innerHTML = `
                    <input type="hidden" data-field="type" value="text">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-md bg-brand-primary/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-brand-primary">Text Section</span>
                        <div class="flex items-center gap-1.5 text-xs">
                            <button type="button" data-move-up class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↑</button>
                            <button type="button" data-move-down class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↓</button>
                            <button type="button" data-remove-block class="rounded border border-rose-200 px-2 py-1 font-medium text-rose-600 hover:bg-rose-50">Remove</button>
                        </div>
                    </div>
                    <input type="text" data-field="heading" placeholder="Section Heading (e.g. The Challenge, Automation Architecture, Results)" class="block w-full rounded-lg border border-surface-border px-3 py-2 text-sm font-semibold text-brand-navy focus:border-brand-primary focus:outline-none">
                    <textarea data-field="body" rows="3" placeholder="Write the case study details for this section..." class="mt-2.5 block w-full rounded-lg border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"></textarea>
                `;
                container.appendChild(card);
                attachCardEvents(card);
                reindexBlocks();
            });

            addImageBtn?.addEventListener('click', () => {
                const card = document.createElement('div');
                card.className = 'rounded-xl border border-surface-border bg-white p-4 shadow-2xs';
                card.setAttribute('data-block-card', '');
                card.setAttribute('data-block-type', 'image');
                card.innerHTML = `
                    <input type="hidden" data-field="type" value="image">
                    <input type="hidden" data-field="existing_image" value="">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-md bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-amber-800">Image Block</span>
                        <div class="flex items-center gap-1.5 text-xs">
                            <button type="button" data-move-up class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↑</button>
                            <button type="button" data-move-down class="rounded border border-surface-border px-2 py-1 font-medium text-gray-600 hover:bg-gray-50">↓</button>
                            <button type="button" data-remove-block class="rounded border border-rose-200 px-2 py-1 font-medium text-rose-600 hover:bg-rose-50">Remove</button>
                        </div>
                    </div>
                    <input type="file" data-field="image" accept="image/*,.png,.jpg,.jpeg,.webp" class="block w-full cursor-pointer rounded-lg border border-surface-border bg-white p-1.5 text-xs text-gray-600 file:mr-3 file:cursor-pointer file:rounded file:border-0 file:bg-brand-navy file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    <input type="text" data-field="caption" placeholder="Image caption (optional)" class="mt-2.5 block w-full rounded-lg border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                `;
                container.appendChild(card);
                attachCardEvents(card);
                reindexBlocks();
            });

            reindexBlocks();
        })();
    </script>
@endsection
