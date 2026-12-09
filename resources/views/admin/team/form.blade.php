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
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $member->sort_order ?? 0) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>

            <div class="flex items-end pb-2.5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active)) class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    <span>Visible on website</span>
                </label>
            </div>
        </div>

        <div>
            <label for="linkedin_url" class="block text-sm font-semibold text-brand-navy">LinkedIn URL (optional)</label>
            <input id="linkedin_url" name="linkedin_url" type="url" value="{{ old('linkedin_url', $member->linkedin_url) }}" placeholder="https://linkedin.com/in/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            @error('linkedin_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="photo" class="block text-sm font-semibold text-brand-navy">Upload Portrait (optional)</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-xs text-gray-600">
                @error('photo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="photo_path" class="block text-sm font-semibold text-brand-navy">Or Existing Image Path</label>
                <input id="photo_path" name="photo_path" type="text" value="{{ old('photo_path', $member->photo_path) }}" placeholder="images/team-babar.jpg" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Member' : 'Create Member' }}
            </button>
        </div>
    </form>
@endsection
