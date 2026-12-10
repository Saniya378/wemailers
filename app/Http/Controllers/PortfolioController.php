<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the public Portfolio page grouped into sections by platform.
     */
    public function __invoke(Request $request): View
    {
        $activePlatform = trim((string) $request->query('platform', ''));
        $search = trim((string) $request->query('search', ''));

        $allPublished = PortfolioItem::query()
            ->with('teamMember')
            ->published()
            ->ordered()
            ->get();

        $availablePlatforms = collect(PortfolioItem::PLATFORMS)
            ->merge($allPublished->pluck('platform')->filter())
            ->unique()
            ->values();

        $filtered = $allPublished
            ->when($activePlatform !== '', fn ($col) => $col->where('platform', $activePlatform))
            ->when($search !== '', function ($col) use ($search) {
                $needle = mb_strtolower($search);

                return $col->filter(function (PortfolioItem $item) use ($needle): bool {
                    return str_contains(mb_strtolower($item->title), $needle)
                        || str_contains(mb_strtolower($item->platform), $needle)
                        || str_contains(mb_strtolower($item->category), $needle)
                        || str_contains(mb_strtolower((string) $item->client_name), $needle)
                        || str_contains(mb_strtolower($item->summary), $needle);
                });
            })
            ->values();

        $sections = $filtered
            ->groupBy(fn (PortfolioItem $item): string => $item->platform ?: 'Direct')
            ->sortBy(function ($group, string $platform): int {
                $index = array_search($platform, PortfolioItem::PLATFORMS, true);

                return $index === false ? 999 : $index;
            });

        return view('pages.portfolio', [
            'sections' => $sections,
            'platforms' => $availablePlatforms,
            'activePlatform' => $activePlatform,
            'search' => $search,
        ]);
    }
}
