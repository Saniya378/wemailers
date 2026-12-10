<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'WeMailers Pvt. Ltd. — Digital Marketing Agency')</title>
    <meta name="description" content="@yield('meta_description', 'WeMailers Pvt. Ltd. is a corporate digital marketing agency serving international businesses.')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph & Social Metadata --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WeMailers Pvt. Ltd.">
    <meta property="og:title" content="@yield('title', 'WeMailers Pvt. Ltd. — Digital Marketing Agency')">
    <meta property="og:description" content="@yield('meta_description', 'WeMailers Pvt. Ltd. is a corporate digital marketing agency serving international businesses.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/wemailers-logo-official.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/jpeg" href="{{ asset('images/wemailers-logo-official.jpg') }}">

    {{-- Organization Structured Data --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'WeMailers Pvt. Ltd.',
            'url' => 'https://wemailers.com',
            'logo' => asset('images/wemailers-logo-official.jpg'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $ga4MeasurementId = \App\Models\Setting::getValue('ga4_measurement_id');
    @endphp
    @if (app()->isProduction() && ! empty($ga4MeasurementId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4MeasurementId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($ga4MeasurementId));
        </script>
    @endif

    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-white text-slate-700 antialiased selection:bg-brand-primary/15 selection:text-brand-navy">
    {{-- Accessibility Skip Link --}}
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-100 focus:rounded-lg focus:bg-brand-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg"
    >
        Skip to main content
    </a>

    <x-header />

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    {{-- Back to Top Button --}}
    <button
        type="button"
        data-back-to-top
        aria-label="Back to top"
        class="fixed bottom-6 right-6 z-40 hidden h-11 w-11 items-center justify-center rounded-full bg-brand-primary text-white shadow-lg transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-primary-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary"
    >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
        </svg>
    </button>

    @stack('scripts')
</body>
</html>
