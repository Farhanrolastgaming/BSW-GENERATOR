<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'wordpress_site_id',
        'blogger_site_id',
        'wp_post_id',
        'blogger_post_id',
        'title',
        'url',
        'seo_title',
        'meta_desc',
        'views_count',
        'google_page',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    public function wordpressSite(): BelongsTo
    {
        return $this->belongsTo(WordpressSite::class);
    }

    public function bloggerSite(): BelongsTo
    {
        return $this->belongsTo(BloggerSite::class);
    }
}
