<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrafficStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'wordpress_site_id',
        'blogger_site_id',
        'visitors_count',
        'month',
        'year',
    ];

    protected $casts = [
        'visitors_count' => 'integer',
        'month' => 'integer',
        'year' => 'integer',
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
