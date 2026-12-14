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
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $member->sort_order ?? 1) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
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
@endsection
