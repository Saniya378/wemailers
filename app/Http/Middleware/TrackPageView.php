<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $response->getStatusCode() === 200
            && ! $request->is('admin*', 'up', 'sitemap.xml')
            && Schema::hasTable('page_views')
        ) {
            $referrer = (string) $request->headers->get('referer', '');
            $ua = strtolower((string) $request->userAgent());
            $device = str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')
                ? 'mobile'
                : 'desktop';

            PageView::query()->create([
                'path' => '/'.ltrim($request->path(), '/'),
                'referrer' => $referrer !== '' ? mb_substr($referrer, 0, 255) : null,
                'source' => $this->resolveSource($request, $referrer),
                'device_type' => $device,
                'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                'created_at' => now(),
            ]);
        }

        return $response;
    }

    private function resolveSource(Request $request, string $referrer): string
    {
        if ($request->query('utm_medium') === 'cpc' || $request->query('gclid') || $request->query('fbclid')) {
            return 'paid';
        }

        if ($referrer === '') {
            return 'direct';
        }

        $host = strtolower((string) parse_url($referrer, PHP_URL_HOST));

        if (str_contains($host, 'google.') || str_contains($host, 'bing.') || str_contains($host, 'duckduckgo.')) {
            return 'organic';
        }

        if (str_contains($host, 'linkedin.') || str_contains($host, 'facebook.') || str_contains($host, 'instagram.') || str_contains($host, 't.co')) {
            return 'social';
        }

        return 'referral';
    }
}
