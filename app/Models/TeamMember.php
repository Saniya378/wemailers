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
     * Return active team members for public pages, falling back to verified defaults if unseeded.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function publicList(): Collection
    {
        if (Schema::hasTable('team_members')) {
            $records = self::query()->active()->ordered()->get();

            if ($records->isNotEmpty()) {
                return $records->map(fn (self $member): array => [
                    'name' => $member->name,
                    'designation' => $member->designation,
                    'photo' => $member->resolvedPhotoUrl(),
                    'monogram' => $member->monogram,
                    'linkedin_url' => $member->linkedin_url,
                    'figma_url' => $member->figma_url,
                    'upwork_url' => $member->upwork_url,
                    'fiverr_url' => $member->fiverr_url,
                ]);
            }
        }

        return collect(self::defaultMembers())->map(fn (array $member): array => [
            'name' => $member['name'],
            'designation' => $member['designation'],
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
