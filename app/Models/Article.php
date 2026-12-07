<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'wordpress_site_id',
        'blogger_site_id',
        'title',
        'slug',
        'content',
        'focus_keyword',
        'seo_plugin',
        'meta_description',
        'featured_image_url',
        'tags',
        'categories',
    ];

    protected $casts = [
        'categories' => 'array',
    ];

    /**
     * Get the user that owns this article.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the WordPress site this article belongs to.
     */
    public function wordpressSite(): BelongsTo
    {
        return $this->belongsTo(WordpressSite::class);
    }

    /**
     * Get the Blogger site this article belongs to.
     */
    public function bloggerSite(): BelongsTo
    {
        return $this->belongsTo(BloggerSite::class);
    }

    /**
     * Get the publishes for this article.
     */
    public function publishes(): HasMany
    {
        return $this->hasMany(ArticlePublish::class);
    }

    /**
     * Alias for publishes relationship.
     */
    public function articlePublishes(): HasMany
    {
        return $this->hasMany(ArticlePublish::class);
    }
}
