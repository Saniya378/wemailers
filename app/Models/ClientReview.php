<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ClientReview extends Model
{
    protected $fillable = [
        'client_id',
        'client_name',
        'client_email',
        'role_or_company',
        'quote',
        'rating',
        'sort_order',
        'is_published',
        'submission_source',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * Return published reviews only (never returns fabricated fallback reviews).
     *
     * @return Collection<int, self>
     */
    public static function publicList(bool $featuredOnly = false): Collection
    {
        if (! Schema::hasTable('client_reviews')) {
            return collect();
        }

        $query = self::query()->published()->ordered();

        if ($featuredOnly) {
            $query->whereIn('sort_order', [1, 2, 3])->limit(3);
        }

        return $query->get();
    }
}
