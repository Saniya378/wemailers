<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class TeamMember extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'designation',
        'profile_title',
        'profile_description',
        'intro_video_url',
        'portfolio_projects',
        'review_ids',
        'photo_path',
        'monogram',
        'linkedin_url',
        'figma_url',
        'upwork_url',
        'fiverr_url',
        'sort_order',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'portfolio_projects' => 'array',
            'review_ids' => 'array',
        ];
    }

    /**
     * Scope to active team members.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to sort team members cleanly.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Resolve the public URL for the member's photo.
     */
    public function resolvedPhotoUrl(): ?string
    {
        if (empty($this->photo_path)) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
            return $this->photo_path;
        }

        if (str_starts_with($this->photo_path, 'images/') || str_starts_with($this->photo_path, 'storage/')) {
            return asset($this->photo_path);
        }

        return asset('storage/'.ltrim($this->photo_path, '/'));
    }

    /**
     * Resolve the public URL for an intro video (external URL or stored file).
     */
    public function resolvedIntroVideoUrl(): ?string
    {
        if (empty($this->intro_video_url)) {
            return null;
        }

        if (str_starts_with($this->intro_video_url, 'http://') || str_starts_with($this->intro_video_url, 'https://')) {
            return $this->intro_video_url;
        }

        if (str_starts_with($this->intro_video_url, 'storage/') || str_starts_with($this->intro_video_url, 'videos/')) {
            return asset($this->intro_video_url);
        }

        return asset('storage/'.ltrim($this->intro_video_url, '/'));
    }

    /**
     * Convert YouTube/Vimeo/Loom URLs into an embeddable iframe URL when applicable.
     */
    public function introVideoEmbedUrl(): ?string
    {
        $url = $this->resolvedIntroVideoUrl();
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        if (preg_match('~loom\.com/(?:share|embed)/([A-Za-z0-9]+)~', $url, $m)) {
            return 'https://www.loom.com/embed/'.$m[1];
        }

        return null;
    }

    /**
     * Return active team members for public pages, falling back to verified defaults if unseeded.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function publicList(bool $featuredOnly = false): Collection
    {
        if (Schema::hasTable('team_members')) {
            $query = self::query()->active()->ordered();

            if ($featuredOnly) {
                $query->whereIn('sort_order', [1, 2, 3])->limit(3);
            }

            $records = $query->get();

            if ($records->isNotEmpty()) {
                return $records->map(fn (self $member): array => [
                    'id' => $member->id,
                    'name' => $member->name,
                    'designation' => $member->designation,
                    'profile_title' => $member->profile_title ?: $member->designation,
                    'profile_description' => $member->profile_description ?: ($member->designation.' at WeMailers Pvt. Ltd., helping businesses grow through measurable email marketing, automation, and digital acquisition.'),
                    'intro_video_url' => $member->resolvedIntroVideoUrl(),
                    'intro_video_embed' => $member->introVideoEmbedUrl(),
                    'portfolio_projects' => collect($member->portfolio_projects ?? [])->map(function (array $proj): array {
                        $images = collect($proj['images'] ?? [])
                            ->filter(fn ($path): bool => is_string($path) && $path !== '')
                            ->map(fn (string $path): string => str_starts_with($path, 'http') ? $path : asset($path))
                            ->values()
                            ->all();

                        $contentBlocks = collect($proj['content_blocks'] ?? [])->map(function (array $b): array {
                            $type = $b['type'] ?? '';
                            $path = $b['path'] ?? '';

                            return [
                                'type' => $type,
                                'value' => $b['value'] ?? '',
                                'url' => $path !== '' ? (str_starts_with($path, 'http') ? $path : asset($path)) : '',
                            ];
                        })->values()->all();

                        return [
                            'title' => $proj['title'] ?? '',
                            'role' => $proj['role'] ?? '',
                            'description' => $proj['description'] ?? '',
                            'skills' => array_values(array_filter(array_map('trim', explode(',', (string) ($proj['skills'] ?? ''))))),
                            'url' => $proj['url'] ?? '',
                            'images' => $images,
                            'content_blocks' => $contentBlocks,
                        ];
                    })->values()->all(),
                    'review_ids' => $member->review_ids ?? [],
                    'photo' => $member->resolvedPhotoUrl(),
                    'monogram' => $member->monogram,
                    'linkedin_url' => $member->linkedin_url,
                    'figma_url' => $member->figma_url,
                    'upwork_url' => $member->upwork_url,
                    'fiverr_url' => $member->fiverr_url,
                ]);
            }
        }

        return collect(self::defaultMembers())->map(fn (array $member, int $index): array => [
            'id' => $index + 1,
            'name' => $member['name'],
            'designation' => $member['designation'],
            'profile_title' => $member['designation'],
            'profile_description' => $member['designation'].' at WeMailers Pvt. Ltd., helping businesses grow through measurable email marketing, automation, and digital acquisition.',
            'intro_video_url' => null,
            'intro_video_embed' => null,
            'portfolio_projects' => [],
            'review_ids' => [],
            'photo' => $member['photo_path'] ? asset($member['photo_path']) : null,
            'monogram' => $member['monogram'],
            'linkedin_url' => $member['linkedin_url'],
            'figma_url' => $member['figma_url'] ?? null,
            'upwork_url' => $member['upwork_url'] ?? null,
            'fiverr_url' => $member['fiverr_url'] ?? null,
        ]);
    }

    /**
     * Verified default team members for initial seeding and unseeded fallback.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultMembers(): array
    {
        return [
            [
                'name' => 'Babar Faqir',
                'designation' => 'Lead Generation Expert',
                'photo_path' => 'images/team-babar.jpg',
                'monogram' => 'BF',
                'linkedin_url' => null,
                'figma_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Marifat Karim',
                'designation' => 'Automation Expert',
                'photo_path' => 'images/team-marifat.jpg',
                'monogram' => 'MK',
                'linkedin_url' => null,
                'figma_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Muzaffar Faqir',
                'designation' => 'Email Marketing Expert',
                'photo_path' => 'images/team-muzaffar.jpg',
                'monogram' => 'MF',
                'linkedin_url' => null,
                'figma_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
    }
}
