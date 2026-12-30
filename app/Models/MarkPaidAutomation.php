<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarkPaidAutomation extends Model
{
    protected $fillable = [
        'user_id',
        'enabled',
        'last_checked_at',
        'last_marked_at',
        'last_status',
        'last_error',
        'checked_count',
        'marked_count',
        'failed_count',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'last_checked_at' => 'datetime',
            'last_marked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
