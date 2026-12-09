<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'source',
        'status',
        'estimated_value',
        'assigned_to',
        'next_follow_up_at',
        'notes',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'next_follow_up_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    /**
     * Ordered sales pipeline stages.
     *
     * @return array<string, string>
     */
    public static function pipelineStages(): array
    {
        return [
            'new' => 'New',
            'contacted' => 'Contacted',
            'meeting_scheduled' => 'Meeting Scheduled',
            'proposal_sent' => 'Proposal Sent',
            'negotiation' => 'Negotiation',
            'converted' => 'Converted',
            'lost' => 'Lost',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
