<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PortfolioItem;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $items = PortfolioItem::query()->with('teamMember')->ordered()->paginate(15);

        return view('admin.portfolio.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolio.form', [
            'item' => new PortfolioItem([
                'platform' => 'Fiverr',
                'sort_order' => 0,
                'is_published' => true,
                'case_study_blocks' => [],
            ]),
            'platforms' => PortfolioItem::PLATFORMS,
            'categories' => PortfolioItem::CASE_STUDY_CATEGORIES,
            'teamMembers' => TeamMember::query()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAndPrepare($request);
        $item = PortfolioItem::query()->create($data);

        AuditLog::record('portfolio.created', $item, ['title' => $item->title]);

        return redirect()
            ->route('admin.portfolio.index')
            ->with('admin_success', 'Portfolio project added.');
    }

    public function edit(PortfolioItem $portfolio): View
    {
        return view('admin.portfolio.form', [
            'item' => $portfolio,
            'platforms' => PortfolioItem::PLATFORMS,
            'categories' => PortfolioItem::CASE_STUDY_CATEGORIES,
            'teamMembers' => TeamMember::query()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        $data = $this->validateAndPrepare($request, $portfolio);
        $portfolio->update($data);

        AuditLog::record('portfolio.updated', $portfolio, ['title' => $portfolio->title]);

        return redirect()
            ->route('admin.portfolio.index')
            ->with('admin_success', 'Portfolio project updated.');
    }

    public function toggle(PortfolioItem $portfolio): RedirectResponse
    {
        $portfolio->update(['is_published' => ! $portfolio->is_published]);

        AuditLog::record(
            $portfolio->is_published ? 'portfolio.published' : 'portfolio.unpublished',
            $portfolio,
            ['title' => $portfolio->title],
        );

        return redirect()
            ->route('admin.portfolio.index')
            ->with('admin_success', $portfolio->is_published ? 'Portfolio item published.' : 'Portfolio item set to draft.');
    }

    public function destroy(PortfolioItem $portfolio): RedirectResponse
    {
        if ($portfolio->image_path && str_starts_with($portfolio->image_path, 'storage/')) {
            Storage::disk('public')->delete(substr($portfolio->image_path, strlen('storage/')));
        }

        foreach ($portfolio->case_study_blocks ?? [] as $block) {
            if (($block['type'] ?? '') === 'image' && ! empty($block['image_path']) && str_starts_with($block['image_path'], 'storage/')) {
                Storage::disk('public')->delete(substr($block['image_path'], strlen('storage/')));
            }
        }

        AuditLog::record('portfolio.deleted', $portfolio, ['title' => $portfolio->title]);
        $portfolio->delete();

        return redirect()
            ->route('admin.portfolio.index')
            ->with('admin_success', 'Portfolio project deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAndPrepare(Request $request, ?PortfolioItem $existing = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'platform' => ['required', 'string', 'max:60'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'team_member_id' => ['nullable', 'integer', 'exists:team_members,id'],
            'summary' => ['required', 'string', 'min:10', 'max:2000'],
            'case_study_tools' => ['nullable', 'string', 'max:255'],
            'case_study_blocks' => ['nullable', 'array'],
            'case_study_blocks.*.type' => ['required', 'in:text,image'],
            'case_study_blocks.*.heading' => ['nullable', 'string', 'max:160'],
            'case_study_blocks.*.body' => ['nullable', 'string', 'max:5000'],
            'case_study_blocks.*.caption' => ['nullable', 'string', 'max:255'],
            'case_study_blocks.*.existing_image' => ['nullable', 'string', 'max:255'],
            'case_study_blocks.*.image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $imagePath = $existing?->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath && str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
            }

            $stored = $request->file('image')->store('portfolio', 'public');
            $imagePath = 'storage/'.$stored;
        }

        $oldBlockImages = collect($existing?->case_study_blocks ?? [])
            ->filter(fn (array $b): bool => ($b['type'] ?? '') === 'image' && ! empty($b['image_path']))
            ->pluck('image_path')
            ->all();

        $blocks = [];
        $retainedImages = [];
        $rawBlocks = $request->input('case_study_blocks', []);

        if (is_array($rawBlocks)) {
            foreach ($rawBlocks as $index => $rawBlock) {
                $type = $rawBlock['type'] ?? '';
                if ($type === 'text') {
                    $heading = trim((string) ($rawBlock['heading'] ?? ''));
                    $body = trim((string) ($rawBlock['body'] ?? ''));
                    if ($heading !== '' || $body !== '') {
                        $blocks[] = [
                            'type' => 'text',
                            'heading' => $heading,
                            'body' => $body,
                        ];
                    }
                } elseif ($type === 'image') {
                    $blockImage = trim((string) ($rawBlock['existing_image'] ?? ''));
                    if ($request->hasFile("case_study_blocks.{$index}.image")) {
                        $storedBlock = $request->file("case_study_blocks.{$index}.image")->store('portfolio/case-studies', 'public');
                        $blockImage = 'storage/'.$storedBlock;
                    }
                    if ($blockImage !== '') {
                        $retainedImages[] = $blockImage;
                        $blocks[] = [
                            'type' => 'image',
                            'image_path' => $blockImage,
                            'caption' => trim((string) ($rawBlock['caption'] ?? '')),
                        ];
                    }
                }
            }
        }

        foreach ($oldBlockImages as $oldPath) {
            if (! in_array($oldPath, $retainedImages, true) && str_starts_with($oldPath, 'storage/')) {
                Storage::disk('public')->delete(substr($oldPath, strlen('storage/')));
            }
        }

        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'platform' => $validated['platform'],
            'business_name' => $validated['business_name'] ?? null,
            'team_member_id' => $validated['team_member_id'] ?? null,
            'summary' => $validated['summary'],
            'case_study_tools' => $validated['case_study_tools'] ?? null,
            'case_study_blocks' => $blocks,
            'project_url' => $validated['project_url'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) $validated['sort_order'],
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
