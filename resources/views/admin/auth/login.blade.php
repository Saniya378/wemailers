<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>Admin Login — WeMailers Pvt. Ltd.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface-light px-4 py-12 text-gray-800 antialiased">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center">
                <x-brand-logo variant="dark" size="lg" />
            </a>
            <p class="mt-3 text-sm text-gray-500">Sign in to manage inquiries, team, and services.</p>
        </div>

        <div class="rounded-2xl border border-surface-border bg-white p-7 shadow-sm sm:p-8">
            <h1 class="font-display text-xl font-extrabold text-brand-navy">Admin Login</h1>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-brand-navy">Email Address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="mt-2 block w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-surface-border' }} bg-white px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                        placeholder="admin@wemailers.com"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-brand-navy">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-2 block w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/20"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-xs font-medium text-gray-500 hover:text-brand-primary">
                        Back to website
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
                >
                    Sign In
                </button>
            </form>
        </div>
    </div>
</body>
</html>
