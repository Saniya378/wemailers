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
                <label for="designation" class="block text-sm font-semibold text-brand-navy">Designation *</label>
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
            <label for="photo" class="block text-sm font-semibold text-brand-navy">Upload Portrait (PNG, JPG, JPEG, WebP)</label>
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

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Member' : 'Create Member' }}
            </button>
        </div>
    </form>
@endsection
