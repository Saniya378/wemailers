<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTeamMemberRequest;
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
            'member' => new TeamMember(['is_active' => true, 'sort_order' => $nextOrder]),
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

        return [
            'name' => $validated['name'],
            'designation' => $validated['designation'],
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
