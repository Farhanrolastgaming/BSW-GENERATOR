<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyTrafficStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'wordpress_site_id',
        'blogger_site_id',
        'date',
        'visitors_count',
        'pageviews_count',
    ];

    protected $casts = [
        'date' => 'date',
        'visitors_count' => 'integer',
        'pageviews_count' => 'integer',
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
