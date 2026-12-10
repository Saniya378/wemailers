@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'New') . ' Project — WeMailers AMS')
@section('heading', ($isEdit ? 'Edit' : 'New') . ' Project')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Projects</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div>
            <label for="title" class="block text-sm font-semibold text-brand-navy">Project Title *</label>
            <input id="title" name="title" type="text" value="{{ old('title', $project->title) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="client_id" class="block text-sm font-semibold text-brand-navy">Client *</label>
                <select id="client_id" name="client_id" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $project->client_id) === (string) $client->id)>{{ $client->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="team_member_id" class="block text-sm font-semibold text-brand-navy">Project Manager</label>
                <select id="team_member_id" name="team_member_id" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Unassigned</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((string) old('team_member_id', $project->team_member_id) === (string) $member->id)>
                            {{ $member->name }} ({{ $member->designation }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-4">
            <div>
                <label for="status" class="block text-sm font-semibold text-brand-navy">Status *</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'review' => 'Review', 'revision' => 'Revision', 'completed' => 'Completed', 'on_hold' => 'On Hold'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $project->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="priority" class="block text-sm font-semibold text-brand-navy">Priority *</label>
                <select id="priority" name="priority" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('priority', $project->priority) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="budget" class="block text-sm font-semibold text-brand-navy">Budget ($) *</label>
                <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $project->budget) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="progress" class="block text-sm font-semibold text-brand-navy">Progress (%) *</label>
                <input id="progress" name="progress" type="number" min="0" max="100" value="{{ old('progress', $project->progress) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="start_date" class="block text-sm font-semibold text-brand-navy">Start Date</label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="deadline" class="block text-sm font-semibold text-brand-navy">Deadline</label>
                <input id="deadline" name="deadline" type="date" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-brand-navy">Description</label>
            <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('description', $project->description) }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update Project' : 'Create Project' }}
        </button>
    </form>
@endsection
