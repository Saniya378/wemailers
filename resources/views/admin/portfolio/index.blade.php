@extends('layouts.admin')

@section('title', 'Portfolio — WeMailers Admin')
@section('heading', 'Portfolio')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-gray-600">Manage projects showcased on the public Portfolio page.</p>
        <a href="{{ route('admin.portfolio.create') }}" class="rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
            + Add Project
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Project</th>
                        <th class="px-5 py-3.5">Platform</th>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-5 py-3.5">Completed By</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($items as $item)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($item->imageUrl())
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-11 w-16 shrink-0 rounded-lg object-cover ring-1 ring-black/10">
                                    @endif
                                    <div>
                                        <p class="font-semibold text-brand-navy">{{ $item->title }}</p>
                                        <p class="text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($item->summary, 80) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-brand-primary-soft px-2.5 py-1 text-xs font-semibold text-brand-primary">
                                    {{ $item->platform }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-surface-light px-2.5 py-1 text-xs font-medium text-brand-navy">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">{{ $item->teamMember?->name ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $item->is_published,
                                    'bg-amber-50 text-amber-700' => ! $item->is_published,
                                ])>
                                    {{ $item->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs font-semibold whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.portfolio.toggle', $item) }}" class="inline">
                                    @csrf
                                    <button type="submit" @class([
                                        'hover:underline',
                                        'text-emerald-600' => ! $item->is_published,
                                        'text-amber-600' => $item->is_published,
                                    ])>
                                        {{ $item->is_published ? 'Unpublish' : 'Publish' }}
                                    </button>
                                </form>
                                <span class="mx-1.5 text-gray-300">|</span>
                                <a href="{{ route('admin.portfolio.edit', $item) }}" class="text-brand-primary hover:underline">Edit</a>
                                <span class="mx-1.5 text-gray-300">|</span>
                                <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete this portfolio project?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                No portfolio projects added yet. Add one above to showcase your work on the public website.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
