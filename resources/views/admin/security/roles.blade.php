@extends('layouts.admin')

@section('title', 'Roles & Permissions — WeMailers Admin')
@section('heading', 'Roles & Permissions (RBAC)')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-4 lg:col-span-5">
            <h2 class="font-display text-base font-bold text-brand-navy">System Roles</h2>

            @foreach ($roles as $role)
                <div class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-base font-bold text-brand-navy">{{ $role->name }}</h3>
                        <span class="rounded-full bg-surface-light px-2.5 py-1 text-xs font-semibold text-gray-600">
                            {{ $role->users->count() }} {{ \Illuminate\Support\Str::plural('user', $role->users->count()) }}
                        </span>
                    </div>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-600">{{ $role->description }}</p>
                    <p class="mt-3 text-[11px] font-semibold text-brand-primary">
                        @if ($role->slug === \App\Models\Role::SUPER_ADMIN)
                            All Permissions (Unrestricted)
                        @else
                            {{ $role->permissions->count() }} assigned permissions
                        @endif
                    </p>
                </div>
            @endforeach
        </div>

        <div class="lg:col-span-7">
            <h2 class="mb-4 font-display text-base font-bold text-brand-navy">Permission Matrix</h2>

            <div class="space-y-4">
                @foreach ($permissionsByModule as $module => $perms)
                    <div class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-primary">{{ $module }}</h3>
                        <ul class="mt-3 divide-y divide-surface-border">
                            @foreach ($perms as $perm)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-sm">
                                    <span class="font-medium text-brand-navy">{{ $perm->name }}</span>
                                    <code class="rounded bg-surface-light px-2 py-0.5 text-xs text-gray-600">{{ $perm->slug }}</code>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
