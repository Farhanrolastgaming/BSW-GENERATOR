<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainBlacklist extends Model
{
    protected $fillable = [
        'domain_or_ip',
        'reason',
        'blocked_by',
    ];

    public function blockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }

    /**
     * Check if a domain or URL host is in the blacklist or is a disallowed private IP.
     */
    public static function isBlocked(string $urlOrDomain): bool
    {
        $parsed = parse_url($urlOrDomain);
        $host = strtolower($parsed['host'] ?? $urlOrDomain);

        // Strip port if present
        $host = explode(':', $host)[0];

        // 1. Check database blacklist
        if (self::where('domain_or_ip', $host)->exists()) {
            return true;
        }

        // 2. SSRF Guard: Prevent private/reserved IPs
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return true; // private or reserved IP
            }
        }

        // 3. Localhost prevention
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'])) {
            return true;
        }

        return false;
    }
}
