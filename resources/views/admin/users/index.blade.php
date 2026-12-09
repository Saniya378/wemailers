@extends('layouts.admin')

@section('title', 'Users — WeMailers Admin')
@section('heading', 'Admin & Staff Users')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-gray-600">Manage user accounts and role-based access levels.</p>
        <a href="{{ route('admin.users.create') }}" class="rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
            + Add User
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @foreach ($users as $user)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-navy">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-brand-primary">
                                {{ $user->role?->name ?? 'Unassigned' }}
                            </td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $user->is_active,
                                    'bg-gray-100 text-gray-500' => ! $user->is_active,
                                ])>
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs font-semibold">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-brand-primary hover:underline">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <span class="mx-1.5 text-gray-300">|</span>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user account?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-rose-600">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
