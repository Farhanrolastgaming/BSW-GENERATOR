<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Keyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'wordpress_site_id',
        'blogger_site_id',
        'keyword_phrase',
        'target_url',
    ];

    public function wordpressSite(): BelongsTo
    {
        return $this->belongsTo(WordpressSite::class);
    }

    public function bloggerSite(): BelongsTo
    {
        return $this->belongsTo(BloggerSite::class);
    }

    public function rankings(): HasMany
    {
        return $this->hasMany(KeywordRanking::class)->orderBy('year', 'desc')->orderBy('month', 'desc');
    }

    /**
     * Get the latest ranking record for this keyword.
     */
    public function latestRanking(): HasOne
    {
        return $this->hasOne(KeywordRanking::class)->latestOfMany();
    }
}
