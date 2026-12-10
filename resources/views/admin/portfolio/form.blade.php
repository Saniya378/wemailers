@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Portfolio Project' : 'Add Portfolio Project') . ' — WeMailers Admin')
@section('heading', $isEdit ? 'Edit Portfolio Project' : 'Add Portfolio Project')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Portfolio</a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.portfolio.update', $item) : route('admin.portfolio.store') }}"
        enctype="multipart/form-data"
        class="max-w-2xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block text-sm font-semibold text-brand-navy">Project Title *</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $item->title) }}" placeholder="e.g. SaaS Lifecycle Email Overhaul" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="platform" class="block text-sm font-semibold text-brand-navy">Platform *</label>
                <select id="platform" name="platform" required class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ($platforms as $platformOption)
                        <option value="{{ $platformOption }}" @selected(old('platform', $item->platform) === $platformOption)>{{ $platformOption }}</option>
                    @endforeach
                </select>
                @error('platform')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="team_member_id" class="block text-sm font-semibold text-brand-navy">Completed By (Team Member)</label>
                <select id="team_member_id" name="team_member_id" class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Select team member (optional)</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((int) old('team_member_id', $item->team_member_id) === $member->id)>
                            {{ $member->name }} ({{ $member->designation }})
                        </option>
                    @endforeach
                </select>
                @error('team_member_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-brand-navy">Service / Category *</label>
                <input id="category" name="category" type="text" required value="{{ old('category', $item->category) }}" placeholder="e.g. Email Marketing" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('category')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="client_name" class="block text-sm font-semibold text-brand-navy">Client / Industry (optional)</label>
                <input id="client_name" name="client_name" type="text" value="{{ old('client_name', $item->client_name) }}" placeholder="e.g. Northstar SaaS" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('client_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="summary" class="block text-sm font-semibold text-brand-navy">Project Summary *</label>
            <textarea id="summary" name="summary" rows="4" required placeholder="Describe the project scope, solution, and deliverables..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('summary', $item->summary) }}</textarea>
            @error('summary')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="project_url" class="block text-sm font-semibold text-brand-navy">Project / Platform Link (URL)</label>
                <input id="project_url" name="project_url" type="url" value="{{ old('project_url', $item->project_url) }}" placeholder="https://www.upwork.com/... or https://www.fiverr.com/..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('project_url')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-brand-navy">Sort Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $item->sort_order) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-brand-navy">Project Thumbnail (PNG, JPG, JPEG, WEBP — optional)</label>
            <div class="mt-2 flex flex-wrap items-center gap-4">
                @if ($isEdit && $item->imageUrl())
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-14 w-22 shrink-0 rounded-xl object-cover ring-1 ring-black/10">
                @endif
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/*,.png,.jpg,.jpeg,.webp"
                    class="block w-full max-w-md cursor-pointer rounded-xl border border-surface-border bg-white p-2 text-xs text-gray-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-navy file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-primary"
                >
            </div>
            @error('image')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm font-medium text-brand-navy">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published)) class="h-4 w-4 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
            <span>Published on public Portfolio page</span>
        </label>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-brand-primary px-7 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                {{ $isEdit ? 'Update Project' : 'Save Project' }}
            </button>
        </div>
    </form>
@endsection
