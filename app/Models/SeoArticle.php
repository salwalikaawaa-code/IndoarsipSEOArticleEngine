<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoArticle extends Model
{
    protected $fillable = [
        'title',
        'focus_keyword',
        'slug',
        'meta_description',
        'content',
        'status',
        'ai_article_id',
        'image_suggestion_id',
    ];

    public function aiArticle(): BelongsTo
    {
        return $this->belongsTo(AiArticle::class);
    }

    public function imageSuggestion(): BelongsTo
    {
        return $this->belongsTo(ImageSuggestion::class);
    }

    public function articleReferences(): HasMany
    {
        return $this->hasMany(ArticleReference::class);
    }
}
