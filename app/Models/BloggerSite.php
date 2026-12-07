<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloggerSite extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'blog_id',
        'name',
        'url',
        'google_account_email',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'status',
        'posts_count',
        'last_synced_at',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'token_expires_at' => 'datetime',
        'posts_count' => 'integer',
        'last_synced_at' => 'datetime',
    ];

    /**
     * User pemilik blog Blogger ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Artikel yang ditautkan ke blog Blogger ini.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Riwayat artikel yang diterbitkan ke blog Blogger ini.
     */
    public function articlePublishes(): HasMany
    {
        return $this->hasMany(ArticlePublish::class);
    }

    public function wpPosts(): HasMany
    {
        return $this->hasMany(WpPost::class);
    }

    public function keywords(): HasMany
    {
        return $this->hasMany(Keyword::class);
    }

    public function trafficStats(): HasMany
    {
        return $this->hasMany(TrafficStat::class);
    }

    public function dailyTrafficStats(): HasMany
    {
        return $this->hasMany(DailyTrafficStat::class);
    }

    public function getGscTargetSiteUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Favicon URL / logo Blogger.
     */
    public function getFaviconUrlAttribute(): string
    {
        return asset('image/blogger.png');
    }

    /**
     * Clean Hostname (contoh: portalsoloraya.blogspot.com).
     */
    public function getCleanHostAttribute(): string
    {
        return parse_url($this->url, PHP_URL_HOST) ?: preg_replace('#^https?://#', '', rtrim($this->url, '/'));
    }
}
