@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' Client Review — WeMailers Admin')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' Client Review')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.reviews.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Reviews</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.reviews.update', $review) : route('admin.reviews.store') }}" class="max-w-2xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="client_name" class="block text-sm font-semibold text-brand-navy">Client Name *</label>
                <input id="client_name" name="client_name" type="text" value="{{ old('client_name', $review->client_name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('client_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="role_or_company" class="block text-sm font-semibold text-brand-navy">Role / Company (optional)</label>
                <input id="role_or_company" name="role_or_company" type="text" value="{{ old('role_or_company', $review->role_or_company) }}" placeholder="Founder, Acme Corp" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div>
            <label for="quote" class="block text-sm font-semibold text-brand-navy">Verified Review *</label>
            <textarea id="quote" name="quote" rows="4" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('quote', $review->quote) }}</textarea>
            @error('quote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="rating" class="block text-sm font-semibold text-brand-navy">Rating (1–5) *</label>
                <select id="rating" name="rating" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ([5, 4, 3, 2, 1] as $stars)
                        <option value="{{ $stars }}" @selected((int) old('rating', $review->rating) === $stars)>{{ $stars }} Stars</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-semibold text-brand-navy">Sort Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="1" value="{{ old('sort_order', $review->sort_order ?: 1) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('sort_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end pb-2.5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $review->is_published)) class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    <span>Publish on website</span>
                </label>
            </div>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update Review' : 'Save Review' }}
        </button>
    </form>
@endsection
