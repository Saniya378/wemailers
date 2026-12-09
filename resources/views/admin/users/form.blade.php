@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' User — WeMailers Admin')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' User')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Users</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-2xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-semibold text-brand-navy">Full Name *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-brand-navy">Email Address *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="role_id" class="block text-sm font-semibold text-brand-navy">Role *</label>
                <select id="role_id" name="role_id" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-brand-navy">
                    Password {{ $isEdit ? '(leave blank to keep)' : '*' }}
                </label>
                <input id="password" name="password" type="password" @if (! $isEdit) required @endif class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                <span>Active account (allowed to sign in)</span>
            </label>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update User' : 'Create User' }}
        </button>
    </form>
@endsection
