<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitorProTracker extends Model
{
    protected $fillable = [
        'user_id',
        'ad_payload',
        'merchant_id',
        'merchant_name',
        'tracking',
        'plus_mode',
        'timer_ms',
        'topper_interval_ms',
        'last_price_check_at',
        'last_merchant_price',
        'latest_topper_price',
        'last_successful_update_at',
        'status',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'ad_payload' => 'array',
            'tracking' => 'boolean',
            'plus_mode' => 'boolean',
            'last_price_check_at' => 'datetime',
            'last_successful_update_at' => 'datetime',
            'last_merchant_price' => 'decimal:8',
            'latest_topper_price' => 'decimal:8',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
