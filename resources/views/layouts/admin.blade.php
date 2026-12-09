<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Admin Panel — WeMailers Pvt. Ltd.')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-light text-gray-800 antialiased" data-admin-shell>
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="hidden w-64 shrink-0 flex-col bg-brand-navy text-gray-300 lg:flex">
            <div class="flex h-16 items-center border-b border-white/10 px-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                    <x-brand-logo variant="light" size="md" />
                </a>
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5" aria-label="Admin Navigation">
                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">Overview</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            @class([
                                'flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.dashboard'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                            ])
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                            <span>Dashboard</span>
                        </a>
                        <a
                            href="{{ route('admin.analytics') }}"
                            @class([
                                'flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.analytics'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.analytics'),
                            ])
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                            <span>Analytics Center</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">CRM &amp; Sales</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.clients.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.clients.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.clients.*'),
                            ])
                        >
                            Clients
                        </a>
                        <a
                            href="{{ route('admin.leads.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.leads.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.leads.*'),
                            ])
                        >
                            Leads Pipeline
                        </a>
                        <a
                            href="{{ route('admin.inquiries.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.inquiries.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.inquiries.*'),
                            ])
                        >
                            Contact Inquiries
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">Operations</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.projects.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.projects.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.projects.*'),
                            ])
                        >
                            Projects
                        </a>
                        <a
                            href="{{ route('admin.tasks.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.tasks.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.tasks.*'),
                            ])
                        >
                            Tasks
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">Finance</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.invoices.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.invoices.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.invoices.*'),
                            ])
                        >
                            Invoices
                        </a>
                        <a
                            href="{{ route('admin.expenses.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.expenses.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.expenses.*'),
                            ])
                        >
                            Expenses
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">Marketing &amp; CMS</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.campaigns.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.campaigns.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.campaigns.*'),
                            ])
                        >
                            Campaigns
                        </a>
                        <a
                            href="{{ route('admin.team.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.team.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.team.*'),
                            ])
                        >
                            Team
                        </a>
                        <a
                            href="{{ route('admin.services.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.services.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.services.*'),
                            ])
                        >
                            Services
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">System &amp; Security</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.settings.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.settings.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.settings.*'),
                            ])
                        >
                            Settings
                        </a>
                        <a
                            href="{{ route('admin.users.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.users.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.users.*'),
                            ])
                        >
                            Users
                        </a>
                        <a
                            href="{{ route('admin.roles.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.roles.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.roles.*'),
                            ])
                        >
                            Roles &amp; Permissions
                        </a>
                        <a
                            href="{{ route('admin.audit-logs.index') }}"
                            @class([
                                'flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                                'bg-brand-primary text-white font-semibold shadow-xs' => request()->routeIs('admin.audit-logs.*'),
                                'text-gray-300 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.audit-logs.*'),
                            ])
                        >
                            Audit Logs
                        </a>
                    </div>
                </div>
            </nav>

            <div class="space-y-2 border-t border-white/10 p-4">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-medium text-gray-200 transition-colors hover:bg-white/10"
                >
                    <span>View Public Website</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-xl px-3.5 py-2 text-left text-xs font-medium text-gray-400 transition-colors hover:bg-white/5 hover:text-white"
                    >
                        Sign Out ({{ auth()->user()->email }})
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-surface-border bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="lg:hidden">
                        <x-brand-logo variant="dark" size="md" />
                    </a>
                    <h1 class="font-display text-lg font-bold text-brand-navy sm:text-xl">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3 lg:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-gray-700 hover:text-brand-primary">Dashboard</a>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-gray-700 hover:text-brand-primary">Inquiries</a>
                    <a href="{{ route('admin.team.index') }}" class="text-xs font-semibold text-gray-700 hover:text-brand-primary">Team</a>
                    <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-gray-700 hover:text-brand-primary">Services</a>
                </div>

                <div class="relative hidden lg:block">
                    <button
                        type="button"
                        data-admin-menu-toggle
                        aria-expanded="false"
                        aria-haspopup="true"
                        class="inline-flex items-center gap-2 rounded-xl border border-surface-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy shadow-2xs transition-colors hover:border-brand-primary/40 hover:bg-surface-light"
                    >
                        <span class="h-2 w-2 rounded-full bg-brand-primary" aria-hidden="true"></span>
                        <span>Admin</span>
                        <svg class="h-3.5 w-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div
                        data-admin-menu
                        class="absolute right-0 mt-2 hidden w-44 overflow-hidden rounded-xl border border-surface-border bg-white py-1.5 shadow-lg"
                    >
                        <a
                            href="{{ route('home') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block px-4 py-2 text-xs font-semibold text-brand-navy transition-colors hover:bg-surface-light hover:text-brand-primary"
                        >
                            View Site
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="block w-full px-4 py-2 text-left text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('admin_success'))
                    <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('admin_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-semibold">Please fix the errors below.</p>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
