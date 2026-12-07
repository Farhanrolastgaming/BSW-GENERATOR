<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeywordRanking extends Model
{
    use HasFactory;

    protected $fillable = [
        'keyword_id',
        'google_rank',
        'clicks',
        'impressions',
        'month',
        'year',
    ];

    protected $casts = [
        'google_rank' => 'integer',
        'clicks' => 'integer',
        'impressions' => 'integer',
        'month' => 'integer',
        'year' => 'integer',
    ];

    public function keyword(): BelongsTo
    {
        return $this->belongsTo(Keyword::class);
    }
}
