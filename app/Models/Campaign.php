<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    protected $fillable = [
        'client_id',
        'name',
        'platform',
        'sent_count',
        'delivered_count',
        'open_rate',
        'click_rate',
        'bounce_rate',
        'unsubscribe_rate',
        'status',
        'sent_at',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'sent_count' => 'integer',
            'delivered_count' => 'integer',
            'open_rate' => 'decimal:2',
            'click_rate' => 'decimal:2',
            'bounce_rate' => 'decimal:2',
            'unsubscribe_rate' => 'decimal:2',
            'sent_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
