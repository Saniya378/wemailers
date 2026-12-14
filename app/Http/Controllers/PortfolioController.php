<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the public Portfolio page.
     */
    public function index(Request $request): View
    {
        $activeCategory = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('search', ''));

        $allPublished = PortfolioItem::query()
            ->with('teamMember')
            ->published()
            ->ordered()
            ->get();

        $availableCategories = collect(PortfolioItem::CASE_STUDY_CATEGORIES)
            ->merge($allPublished->pluck('category')->filter())
            ->unique()
            ->values();

        $projects = $allPublished
            ->when($activeCategory !== '', function ($col) use ($activeCategory) {
                $needle = mb_strtolower($activeCategory);

                return $col->filter(fn (PortfolioItem $item): bool => mb_strtolower($item->category) === $needle);
            })
            ->when($search !== '', function ($col) use ($search) {
                $needle = mb_strtolower($search);

                return $col->filter(function (PortfolioItem $item) use ($needle): bool {
                    return str_contains(mb_strtolower($item->title), $needle)
                        || str_contains(mb_strtolower($item->platform), $needle)
                        || str_contains(mb_strtolower($item->category), $needle)
                        || str_contains(mb_strtolower((string) $item->business_name), $needle)
                        || str_contains(mb_strtolower($item->summary), $needle);
                });
            })
            ->values();

        return view('pages.portfolio', [
            'projects' => $projects,
            'categories' => $availableCategories,
            'activeCategory' => $activeCategory,
            'search' => $search,
        ]);
    }
}
