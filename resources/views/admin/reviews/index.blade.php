@extends('layouts.admin')

@section('title', 'Client Reviews — WeMailers Admin')
@section('heading', 'Client Reviews')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-gray-600">Only verified, published reviews are displayed on the public website.</p>
        <a href="{{ route('admin.reviews.create') }}" class="rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
            + Add Review
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Client</th>
                        <th class="px-5 py-3.5">Review</th>
                        <th class="px-5 py-3.5">Source</th>
                        <th class="px-5 py-3.5">Rating</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($reviews as $review)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-navy">{{ $review->client_name }}</p>
                                @if ($review->role_or_company)
                                    <p class="text-xs text-gray-500">{{ $review->role_or_company }}</p>
                                @endif
                            </td>
                            <td class="max-w-md px-5 py-4 text-xs leading-relaxed text-gray-600">
                                {{ \Illuminate\Support\Str::limit($review->quote, 120) }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $sourceLabel = match ($review->submission_source) {
                                        'public_email' => 'Verified Email',
                                        'invite_link' => 'Invite Link',
                                        default => 'Admin',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full bg-surface-light px-2.5 py-1 text-xs font-medium text-gray-600">
                                    {{ $sourceLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-amber-600">{{ $review->rating }} / 5</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $review->is_published,
                                    'bg-amber-50 text-amber-700' => ! $review->is_published,
                                ])>
                                    {{ $review->is_published ? 'Published' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs font-semibold whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}" class="inline">
                                    @csrf
                                    <button type="submit" @class([
                                        'hover:underline',
                                        'text-emerald-600' => ! $review->is_published,
                                        'text-amber-600' => $review->is_published,
                                    ])>
                                        {{ $review->is_published ? 'Unpublish' : 'Publish' }}
                                    </button>
                                </form>
                                <span class="mx-1.5 text-gray-300">|</span>
                                <a href="{{ route('admin.reviews.edit', $review) }}" class="text-brand-primary hover:underline">Edit</a>
                                <span class="mx-1.5 text-gray-300">|</span>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="inline" onsubmit="return confirm('Delete this review?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                No client reviews added yet. Verified clients can submit reviews on the public Reviews page or via a private invite link.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
