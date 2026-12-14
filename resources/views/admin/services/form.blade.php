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

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="image" class="block text-sm font-semibold text-brand-navy">Primary Image (PNG, JPG, JPEG, WebP)</label>
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/*,.png,.jpg,.jpeg,.webp"
                    class="mt-2 block w-full cursor-pointer rounded-xl border border-surface-border bg-white p-2 text-xs text-gray-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-navy file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-primary"
                >
                @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image_alt" class="block text-sm font-semibold text-brand-navy">Image Alt Text</label>
                <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $service->image_alt) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="rounded-xl border border-surface-border bg-surface-light/60 p-4" data-gallery-uploader>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <label for="gallery_images" class="block text-sm font-semibold text-brand-navy">
                        Additional Scrollable Gallery Images (Multiple)
                    </label>
                    <p class="mt-0.5 text-xs text-gray-500">
                        Add as many images as you want (you can select multiple at once or add more one by one).
                    </p>
                </div>
                <button
                    type="button"
                    data-gallery-add-btn
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-primary px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-primary-hover"
                >
                    <span>+ Add Images</span>
                </button>
            </div>

            <input
                id="gallery_images"
                name="gallery_images[]"
                type="file"
                multiple
                accept="image/*,.png,.jpg,.jpeg,.webp"
                data-gallery-input
                class="sr-only"
            >

            <div data-gallery-preview-wrapper class="mt-3 hidden">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-primary">
                    Queued Images to Upload (<span data-gallery-count>0</span>)
                </p>
                <div data-gallery-preview-grid class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
            </div>

            @error('gallery_images') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            @error('gallery_images.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

            @if ($isEdit && ! empty($service->gallery_images))
                <div class="mt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Current Gallery Images (check to remove)</p>
                    <div class="mt-2.5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($service->gallery_images as $galleryPath)
                            <label class="group relative block cursor-pointer overflow-hidden rounded-lg border border-surface-border bg-white p-1.5">
                                <img
                                    src="{{ $service->resolveImagePath($galleryPath) }}"
                                    alt="{{ $service->title }} gallery image"
                                    class="aspect-[16/10] w-full rounded object-cover"
                                >
                                <span class="mt-1.5 flex items-center gap-1.5 text-[11px] font-medium text-rose-600">
                                    <input type="checkbox" name="remove_gallery_images[]" value="{{ $galleryPath }}" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                    Remove
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Service' : 'Create Service' }}
            </button>
        </div>
    </form>

    <script>
        (() => {
            const uploader = document.querySelector('[data-gallery-uploader]');
            if (!uploader) return;

            const input = uploader.querySelector('[data-gallery-input]');
            const addBtn = uploader.querySelector('[data-gallery-add-btn]');
            const previewWrapper = uploader.querySelector('[data-gallery-preview-wrapper]');
            const previewGrid = uploader.querySelector('[data-gallery-preview-grid]');
            const countEl = uploader.querySelector('[data-gallery-count]');

            let queued = new DataTransfer();

            const renderPreviews = () => {
                previewGrid.innerHTML = '';
                const files = Array.from(queued.files);
                countEl.textContent = String(files.length);
                previewWrapper.classList.toggle('hidden', files.length === 0);

                files.forEach((file, index) => {
                    const card = document.createElement('div');
                    card.className = 'relative overflow-hidden rounded-lg border border-surface-border bg-white p-1.5';

                    const img = document.createElement('img');
                    img.className = 'aspect-[16/10] w-full rounded object-cover';
                    img.alt = file.name;
                    img.src = URL.createObjectURL(file);
                    img.onload = () => URL.revokeObjectURL(img.src);

                    const footer = document.createElement('div');
                    footer.className = 'mt-1.5 flex items-center justify-between gap-1';

                    const name = document.createElement('span');
                    name.className = 'truncate text-[11px] text-gray-600';
                    name.textContent = file.name;

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'shrink-0 text-[11px] font-semibold text-rose-600 hover:underline';
                    removeBtn.textContent = 'Remove';
                    removeBtn.addEventListener('click', () => {
                        const next = new DataTransfer();
                        Array.from(queued.files).forEach((f, i) => {
                            if (i !== index) next.items.add(f);
                        });
                        queued = next;
                        input.files = queued.files;
                        renderPreviews();
                    });

                    footer.appendChild(name);
                    footer.appendChild(removeBtn);
                    card.appendChild(img);
                    card.appendChild(footer);
                    previewGrid.appendChild(card);
                });
            };

            addBtn?.addEventListener('click', () => input?.click());

            input?.addEventListener('change', () => {
                Array.from(input.files || []).forEach((file) => {
                    const exists = Array.from(queued.files).some(
                        (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                    );
                    if (!exists) {
                        queued.items.add(file);
                    }
                });
                input.files = queued.files;
                renderPreviews();
            });
        })();
    </script>
@endsection
