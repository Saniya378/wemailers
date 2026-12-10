<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'client_id',
        'manager_id',
        'team_member_id',
        'title',
        'description',
        'status',
        'priority',
        'budget',
        'progress',
        'start_date',
        'deadline',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'progress' => 'integer',
            'start_date' => 'date',
            'deadline' => 'date',
            'is_demo' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function managerDisplayName(): string
    {
        return $this->teamMember?->name ?? $this->manager?->name ?? 'Unassigned';
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
