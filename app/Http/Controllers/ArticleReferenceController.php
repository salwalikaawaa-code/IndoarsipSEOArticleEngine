<?php

namespace App\Http\Controllers;

use App\Models\ArticleReference;
use App\Models\SeoArticle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use LogicException;

class ArticleReferenceController extends ModuleCrudController
{
    protected function afterStore(Model $item): void
    {
        $this->synchronizeSeoArticle($item);
    }

    protected function afterUpdate(Model $item): void
    {
        $this->synchronizeSeoArticle($item);
    }

    private function synchronizeSeoArticle(Model $item): void
    {
        if (! $item instanceof ArticleReference) {
            throw new LogicException('Article reference workflow received an unexpected model.');
        }

        DB::transaction(function () use ($item) {
            $seoArticle = $item->seoArticle ?? new SeoArticle;
            $seoArticle->fill([
                'title' => $item->title,
                'focus_keyword' => $item->focus_keyword,
                'meta_description' => $item->meta_description,
                'content' => $item->content,
                'image_suggestion_id' => $item->image_suggestion_id,
            ]);
            $seoArticle->save();

            if ($item->seo_article_id !== $seoArticle->id) {
                $item->forceFill(['seo_article_id' => $seoArticle->id])->saveQuietly();
            }
        });
    }

    protected function module(): array
    {
        return [
            'title' => 'Referensi Artikel',
            'description' => 'Tulis artikel beserta URL, keyword, metadata SEO, dan foto.',
            'route' => 'article-references',
            'model' => ArticleReference::class,
            'with' => ['imageSuggestion'],
            'image_suggestion_field' => 'image_suggestion_id',
            'success_create' => 'Referensi artikel berhasil disimpan.',
            'success_update' => 'Referensi artikel berhasil diperbarui.',
            'success_delete' => 'Referensi artikel berhasil dihapus.',
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Artikel', 'required' => true],
                ['name' => 'url', 'label' => 'URL Artikel', 'type' => 'url'],
                ['name' => 'focus_keyword', 'label' => 'Keyword'],
                ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea'],
                ['name' => 'content', 'label' => 'Isi Artikel', 'type' => 'textarea'],
                ['name' => 'image_suggestion_id', 'label' => 'Foto Referensi', 'type' => 'image_suggestion'],
            ],
            'rules' => [
                'title' => ['required', 'string', 'max:255'],
                'url' => ['nullable', 'url', 'max:255'],
                'focus_keyword' => ['nullable', 'string', 'max:255'],
                'meta_description' => ['nullable', 'string', 'max:500'],
                'content' => ['nullable', 'string'],
                'image_suggestion_id' => ['nullable', 'integer', 'exists:image_suggestions,id'],
                'image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            ],
        ];
    }
}
