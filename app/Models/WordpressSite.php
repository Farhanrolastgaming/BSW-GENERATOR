<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WordpressSite extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'url',
        'wp_username',
        'wp_app_password',
        'status',
        'last_checked_at',
        'last_synced_at',
        'gsc_site_url',
        'gsc_service_account_json',
        'gsc_connected',
        'gsc_last_synced_at',
    ];

    protected $casts = [
        'last_checked_at' => 'datetime',
        'last_synced_at' => 'datetime',
        'gsc_connected' => 'boolean',
        'gsc_last_synced_at' => 'datetime',
    ];

    /**
     * Get target site URL formatted for Google Search Console API.
     */
    public function getGscTargetSiteUrl(): string
    {
        if (!empty($this->gsc_site_url)) {
            return $this->gsc_site_url;
        }

        $parsed = parse_url($this->url);
        $scheme = $parsed['scheme'] ?? 'https';
        $host = $parsed['host'] ?? $this->url;
        return rtrim($scheme . '://' . $host, '/') . '/';
    }

    /**
     * Helper to safely get decrypted application password.
     */
    public function getDecryptedPasswordAttribute(): string
    {
        try {
            return \Illuminate\Support\Facades\Crypt::decryptString($this->wp_app_password);
        } catch (\Exception $e) {
            return (string) $this->wp_app_password;
        }
    }

    /**
     * Get the user that owns this site.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the article publishes for this site.
     */
    public function articlePublishes(): HasMany
    {
        return $this->hasMany(ArticlePublish::class);
    }

    /**
     * Get the articles belonging to this site.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Get the synced WordPress posts for this site.
     */
    public function wpPosts(): HasMany
    {
        return $this->hasMany(WpPost::class);
    }

    /**
     * Get the target keywords for this site.
     */
    public function keywords(): HasMany
    {
        return $this->hasMany(Keyword::class);
    }

    /**
     * Get the monthly traffic statistics for this site.
     */
    public function trafficStats(): HasMany
    {
        return $this->hasMany(TrafficStat::class)->orderBy('year', 'desc')->orderBy('month', 'desc');
    }

    /**
     * Get the daily traffic statistics for this site.
     */
    public function dailyTrafficStats(): HasMany
    {
        return $this->hasMany(DailyTrafficStat::class)->orderBy('date', 'desc');
    }

    /**
     * Get the favicon/logo URL of this WordPress website.
     */
    public function getFaviconUrlAttribute(): string
    {
        $parsed = parse_url($this->url);
        $host = $parsed['host'] ?? '';
        
        if (!empty($host)) {
            return "https://www.google.com/s2/favicons?domain=" . urlencode($host) . "&sz=128";
        }

        return "https://s.w.org/favicon.ico?2";
    }
}
