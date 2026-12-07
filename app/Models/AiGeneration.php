<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGeneration extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'provider',
        'prompt',
        'response',
        'status',
    ];

    /**
     * Get the user that owns this AI generation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
