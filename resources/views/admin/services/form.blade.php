@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' Service — WeMailers Admin')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' Service')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">
            &larr; Back to Services
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
        enctype="multipart/form-data"
        class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8"
    >
        @csrf
        @if ($isEdit)
            @method('PATCH')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-semibold text-brand-navy">Service Title *</label>
                <input id="title" name="title" type="text" value="{{ old('title', $service->title) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-semibold text-brand-navy">Slug (URL anchor) *</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $service->slug) }}" required placeholder="email-marketing" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('slug') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="tag" class="block text-sm font-semibold text-brand-navy">Tag *</label>
                <input id="tag" name="tag" type="text" value="{{ old('tag', $service->tag) }}" required placeholder="Core Channel" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('tag') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-brand-navy">Sort Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>

            <div class="flex items-end pb-2.5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active)) class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    <span>Visible on website</span>
                </label>
            </div>
        </div>

        <div>
            <label for="short_description" class="block text-sm font-semibold text-brand-navy">Short Summary (Homepage Card) *</label>
            <input id="short_description" name="short_description" type="text" maxlength="280" value="{{ old('short_description', $service->short_description) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            @error('short_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-brand-navy">Full Description (Services Page) *</label>
            <textarea id="description" name="description" rows="3" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('description', $service->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="includes_text" class="block text-sm font-semibold text-brand-navy">What It Includes (one per line) *</label>
                <textarea id="includes_text" name="includes_text" rows="5" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('includes_text', implode("\n", $service->includes ?? [])) }}</textarea>
                @error('includes_text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="benefits_text" class="block text-sm font-semibold text-brand-navy">Key Benefits (one per line) *</label>
                <textarea id="benefits_text" name="benefits_text" rows="5" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('benefits_text', implode("\n", $service->benefits ?? [])) }}</textarea>
                @error('benefits_text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="image" class="block text-sm font-semibold text-brand-navy">Upload Image (optional)</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-xs text-gray-600">
                @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image_path" class="block text-sm font-semibold text-brand-navy">Or Existing Image Path</label>
                <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $service->image_path) }}" placeholder="images/services-strategy.jpg" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>

            <div>
                <label for="image_alt" class="block text-sm font-semibold text-brand-navy">Image Alt Text</label>
                <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $service->image_alt) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Service' : 'Create Service' }}
            </button>
        </div>
    </form>
@endsection
