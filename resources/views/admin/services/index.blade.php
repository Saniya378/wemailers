@extends('layouts.admin')

@section('title', 'Services — WeMailers Admin')
@section('heading', 'Services Management')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-gray-600">Manage services shown on the homepage and Services page.</p>
        <a href="{{ route('admin.services.create') }}" class="rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
            + Add Service
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Service</th>
                        <th class="px-5 py-3.5">Tag</th>
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($services as $service)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $service->resolvedImageUrl() }}" alt="{{ $service->title }}" class="h-11 w-16 rounded-lg object-cover ring-1 ring-black/5">
                                    <div>
                                        <p class="font-semibold text-brand-navy">{{ $service->title }}</p>
                                        <p class="text-xs text-gray-500">#{{ $service->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-gray-600">{{ $service->tag }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $service->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $service->is_active,
                                    'bg-gray-100 text-gray-500' => ! $service->is_active,
                                ])>
                                    {{ $service->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-4 text-xs font-semibold">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="text-brand-primary hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-500 hover:text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                                No services in database yet. Run <code>php artisan db:seed</code> or add one above.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
