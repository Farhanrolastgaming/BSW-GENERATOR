<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpApiErrorLog extends Model
{
    protected $fillable = [
        'user_id',
        'wordpress_site_id',
        'endpoint',
        'http_status',
        'error_message',
        'response_payload',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wordpressSite(): BelongsTo
    {
        return $this->belongsTo(WordpressSite::class);
    }

    /**
     * Helper to log WordPress REST API failures.
     */
    public static function record(string $endpoint, ?int $httpStatus, ?string $errorMessage, ?string $responsePayload = null, ?int $siteId = null, ?int $userId = null): self
    {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'wordpress_site_id' => $siteId,
            'endpoint' => $endpoint,
            'http_status' => $httpStatus,
            'error_message' => $errorMessage,
            'response_payload' => $responsePayload,
        ]);
    }
}
