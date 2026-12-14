<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioItem extends Model
{
    public const PLATFORMS = [
        'Fiverr',
        'Upwork',
        'LinkedIn',
        'Direct',
        'Other',
    ];

    public const CASE_STUDY_CATEGORIES = [
        'Email Automation',
        'Email Marketing',
        'Email Deliverability',
        'Marketing Automation',
        'Social Media Marketing',
        'SEO & Content',
        'Paid Advertising',
    ];

    protected $fillable = [
        'title',
        'category',
        'platform',
        'business_name',
        'team_member_id',
        'summary',
        'case_study_tools',
        'case_study_blocks',
        'image_path',
        'project_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
            'case_study_blocks' => 'array',
        ];
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return asset($this->image_path);
    }
}
