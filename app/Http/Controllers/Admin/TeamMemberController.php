<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTeamMemberRequest;
use App\Models\ClientReview;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $members = TeamMember::query()->ordered()->get();

        return view('admin.team.index', [
            'members' => $members,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) (TeamMember::query()->max('sort_order') ?? 0)) + 1;

        return view('admin.team.form', [
            'member' => new TeamMember(['is_active' => true, 'sort_order' => $nextOrder, 'portfolio_projects' => [], 'review_ids' => []]),
            'reviews' => ClientReview::publicList(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreTeamMemberRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);
        TeamMember::query()->create($data);

        return redirect()
            ->route('admin.team.index')
            ->with('admin_success', 'Team member added.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', [
            'member' => $team,
            'reviews' => ClientReview::publicList(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreTeamMemberRequest $request, TeamMember $team): RedirectResponse
    {
        $data = $this->prepareData($request, $team);
        $team->update($data);

        return redirect()
            ->route('admin.team.index')
            ->with('admin_success', 'Team member updated.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        if ($team->photo_path && ! str_starts_with($team->photo_path, 'images/')) {
            Storage::disk('public')->delete($team->photo_path);
        }

        if ($team->intro_video_url && ! str_starts_with($team->intro_video_url, 'http')) {
            Storage::disk('public')->delete($team->intro_video_url);
        }

        foreach ($team->portfolio_projects ?? [] as $proj) {
            foreach ($proj['images'] ?? [] as $imgPath) {
                if (is_string($imgPath) && str_starts_with($imgPath, 'storage/')) {
                    Storage::disk('public')->delete(substr($imgPath, strlen('storage/')));
                }
            }
            foreach ($proj['content_blocks'] ?? [] as $block) {
                $path = $block['path'] ?? null;
                if (is_string($path) && str_starts_with($path, 'storage/')) {
                    Storage::disk('public')->delete(substr($path, strlen('storage/')));
                }
            }
        }

        $team->delete();

        return redirect()
            ->route('admin.team.index')
            ->with('admin_success', 'Team member removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(StoreTeamMemberRequest $request, ?TeamMember $existing = null): array
    {
        $validated = $request->validated();
        $photoPath = $validated['photo_path'] ?? $existing?->photo_path;

        if ($request->hasFile('photo')) {
            if ($existing?->photo_path && ! str_starts_with($existing->photo_path, 'images/')) {
                Storage::disk('public')->delete($existing->photo_path);
            }
            $photoPath = $request->file('photo')->store('team', 'public');
        }

        $introVideoUrl = $existing?->intro_video_url;

        if ($request->boolean('remove_intro_video')) {
            if ($introVideoUrl && ! str_starts_with($introVideoUrl, 'http')) {
                Storage::disk('public')->delete($introVideoUrl);
            }
            $introVideoUrl = null;
        }

        if (! empty($validated['intro_video_url'])) {
            if ($introVideoUrl && ! str_starts_with($introVideoUrl, 'http')) {
                Storage::disk('public')->delete($introVideoUrl);
            }
            $introVideoUrl = $validated['intro_video_url'];
        }

        if ($request->hasFile('intro_video')) {
            if ($introVideoUrl && ! str_starts_with($introVideoUrl, 'http')) {
                Storage::disk('public')->delete($introVideoUrl);
            }
            $introVideoUrl = $request->file('intro_video')->store('team/videos', 'public');
        }

        $oldProjectImages = collect($existing?->portfolio_projects ?? [])
            ->flatMap(function (array $p): array {
                $paths = $p['images'] ?? [];
                foreach ($p['content_blocks'] ?? [] as $b) {
                    if (! empty($b['path'])) {
                        $paths[] = $b['path'];
                    }
                }

                return $paths;
            })
            ->filter(fn ($path): bool => is_string($path) && str_starts_with($path, 'storage/'))
            ->values()
            ->all();

        $portfolioProjects = [];
        $retainedProjectImages = [];
        $rawProjects = $request->input('portfolio_projects', []);

        if (is_array($rawProjects)) {
            foreach ($rawProjects as $index => $rawProj) {
                $title = trim((string) ($rawProj['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                $images = [];
                foreach ($rawProj['existing_images'] ?? [] as $existingImg) {
                    if (is_string($existingImg) && trim($existingImg) !== '') {
                        $clean = trim($existingImg);
                        $images[] = $clean;
                        $retainedProjectImages[] = $clean;
                    }
                }

                foreach ($request->file("portfolio_projects.{$index}.images", []) as $file) {
                    if ($file && $file->isValid()) {
                        $stored = 'storage/'.$file->store('team/portfolio', 'public');
                        $images[] = $stored;
                        $retainedProjectImages[] = $stored;
                    }
                }

                $contentBlocks = [];
                foreach ($rawProj['content_blocks'] ?? [] as $bIdx => $rawBlock) {
                    $type = $rawBlock['type'] ?? '';
                    if (in_array($type, ['text', 'link'], true)) {
                        $val = trim((string) ($rawBlock['value'] ?? ''));
                        if ($val !== '') {
                            $contentBlocks[] = ['type' => $type, 'value' => $val];
                        }
                    } elseif (in_array($type, ['image', 'video', 'file'], true)) {
                        $path = trim((string) ($rawBlock['existing_path'] ?? ''));
                        if ($request->hasFile("portfolio_projects.{$index}.content_blocks.{$bIdx}.file")) {
                            $uploaded = $request->file("portfolio_projects.{$index}.content_blocks.{$bIdx}.file");
                            $folder = match ($type) {
                                'video' => 'team/portfolio/videos',
                                'file' => 'team/portfolio/files',
                                default => 'team/portfolio',
                            };
                            $path = 'storage/'.$uploaded->store($folder, 'public');
                        }
                        if ($path !== '') {
                            $retainedProjectImages[] = $path;
                            if ($type === 'image') {
                                $images[] = $path;
                            }
                            $contentBlocks[] = ['type' => $type, 'path' => $path];
                        }
                    }
                }

                $portfolioProjects[] = [
                    'title' => $title,
                    'role' => trim((string) ($rawProj['role'] ?? '')),
                    'description' => trim((string) ($rawProj['description'] ?? '')),
                    'skills' => trim((string) ($rawProj['skills'] ?? '')),
                    'url' => trim((string) ($rawProj['url'] ?? '')),
                    'images' => array_values(array_unique($images)),
                    'content_blocks' => $contentBlocks,
                ];
            }
        }

        foreach ($oldProjectImages as $oldPath) {
            if (! in_array($oldPath, $retainedProjectImages, true)) {
                Storage::disk('public')->delete(substr($oldPath, strlen('storage/')));
            }
        }

        return [
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'profile_title' => $validated['profile_title'] ?? null,
            'profile_description' => $validated['profile_description'] ?? null,
            'intro_video_url' => $introVideoUrl ?: null,
            'portfolio_projects' => $portfolioProjects,
            'review_ids' => array_values(array_map('intval', $validated['review_ids'] ?? [])),
            'monogram' => strtoupper($validated['monogram']),
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'figma_url' => $validated['figma_url'] ?? null,
            'upwork_url' => $validated['upwork_url'] ?? null,
            'fiverr_url' => $validated['fiverr_url'] ?? null,
            'photo_path' => $photoPath ?: null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
