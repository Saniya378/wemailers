@extends('layouts.admin')

@section('title', 'Team Members — WeMailers Admin')
@section('heading', 'Team Members')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600">Manage team specialists and their individual popup profiles.</p>
        <a href="{{ route('admin.team.create') }}" class="rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
            + Add Member
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($members as $member)
            <article class="flex flex-col justify-between rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
                <div>
                    <div class="flex items-center gap-4">
                        @if ($member->resolvedPhotoUrl())
                            <img src="{{ $member->resolvedPhotoUrl() }}" alt="{{ $member->name }}" class="h-16 w-16 rounded-xl object-cover object-top ring-1 ring-black/5">
                        @else
                            <div class="bg-brand-gradient flex h-16 w-16 items-center justify-center rounded-xl font-display text-lg font-extrabold text-white">
                                {{ $member->monogram }}
                            </div>
                        @endif
                        <div>
                            <h2 class="font-display text-base font-bold text-brand-navy">{{ $member->name }}</h2>
                            <p class="text-xs text-gray-500">{{ $member->designation }}</p>
                            <span @class([
                                'mt-1.5 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold',
                                'bg-emerald-50 text-emerald-700' => $member->is_active,
                                'bg-gray-100 text-gray-500' => ! $member->is_active,
                            ])>
                                {{ $member->is_active ? 'Visible' : 'Hidden' }} &middot; Order {{ $member->sort_order }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-surface-border pt-4 text-xs font-semibold">
                    <a href="{{ route('admin.team.edit', $member) }}" class="text-brand-primary hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.team.destroy', $member) }}" onsubmit="return confirm('Remove this team member?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-500 hover:text-rose-600">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-surface-border bg-white p-8 text-center text-sm text-gray-500">
                No team members in database yet. Run <code>php artisan db:seed</code> or add one above.
            </div>
        @endforelse
    </div>
@endsection
