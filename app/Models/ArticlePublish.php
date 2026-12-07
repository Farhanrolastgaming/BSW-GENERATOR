<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticlePublish extends Model
{
    protected $fillable = [
        'article_id',
        'platform',
        'wordpress_site_id',
        'blogger_site_id',
        'wp_post_id',
        'blogger_post_id',
        'blogger_url',
        'status',
        'publish_mode',
        'error_message',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the article this publish belongs to.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Get the wordpress site this publish was sent to.
     */
    public function wordpressSite(): BelongsTo
    {
        return $this->belongsTo(WordpressSite::class);
    }

    /**
     * Get the blogger site this publish was sent to.
     */
    public function bloggerSite(): BelongsTo
    {
        return $this->belongsTo(BloggerSite::class);
    }

    /**
     * URL live postingan (WordPress atau Blogger).
     */
    public function getLiveUrlAttribute(): ?string
    {
        if ($this->platform === 'blogger' && !empty($this->blogger_url)) {
            return $this->blogger_url;
        }

        if ($this->wordpressSite && !empty($this->wordpressSite->url) && $this->wp_post_id) {
            return rtrim($this->wordpressSite->url, '/') . '/?p=' . $this->wp_post_id;
        }

        return null;
    }
}
