<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleReference extends Model
{
    protected $fillable = [
        'title',
        'focus_keyword',
        'meta_description',
        'content',
        'url',
        'image_suggestion_id',
        'seo_article_id',
    ];

    public function imageSuggestion(): BelongsTo
    {
        return $this->belongsTo(ImageSuggestion::class);
    }

    public function seoArticle(): BelongsTo
    {
        return $this->belongsTo(SeoArticle::class);
    }
}
