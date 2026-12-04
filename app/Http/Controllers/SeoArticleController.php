<?php

namespace App\Http\Controllers;

use App\Models\AiArticle;
use App\Models\ImageSuggestion;
use App\Models\SeoArticle;
use Illuminate\View\View;

class SeoArticleController extends ModuleCrudController
{
    public function create(): View
    {
        $config = $this->module();
        $prefill = [];
        $request = request();

        if ($request->filled('ai_article_id')) {
            $article = AiArticle::query()->findOrFail($request->integer('ai_article_id'));
            $prefill = [
                'ai_article_id' => $article->id,
                'title' => $article->title,
                'focus_keyword' => $article->keyword,
                'content' => $article->content,
            ];
        }

        return view('modules.form', [
            'config' => $config,
            'item' => null,
            'prefill' => $prefill,
            'imageSuggestions' => ImageSuggestion::query()->latest()->get(),
        ]);
    }

    public function edit(string $id): View
    {
        return view('modules.form', [
            'config' => $this->module(),
            'item' => SeoArticle::query()->with('imageSuggestion')->findOrFail($id),
            'prefill' => [],
            'imageSuggestions' => ImageSuggestion::query()->latest()->get(),
        ]);
    }

    protected function module(): array
    {
        return [
            'title' => 'SEO Article Editor',
            'description' => 'Sunting artikel SEO, gunakan draft AI, dan pilih foto untuk artikel.',
            'route' => 'seo-articles',
            'model' => SeoArticle::class,
            'with' => ['imageSuggestion'],
            'image_suggestion_field' => 'image_suggestion_id',
            'success_create' => 'Artikel SEO berhasil disimpan.',
            'success_update' => 'Artikel SEO berhasil diperbarui.',
            'success_delete' => 'Artikel SEO berhasil dihapus.',
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Artikel', 'required' => true],
                ['name' => 'focus_keyword', 'label' => 'Focus Keyword'],
                ['name' => 'slug', 'label' => 'Slug'],
                ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea'],
                ['name' => 'content', 'label' => 'Konten Artikel', 'type' => 'textarea'],
                ['name' => 'image_suggestion_id', 'label' => 'Foto Artikel', 'type' => 'image_suggestion'],
                ['name' => 'status', 'label' => 'Status', 'default' => 'draft'],
            ],
            'rules' => [
                'title' => ['required', 'string', 'max:255'],
                'focus_keyword' => ['nullable', 'string', 'max:255'],
                'slug' => ['nullable', 'string', 'max:255'],
                'meta_description' => ['nullable', 'string', 'max:500'],
                'content' => ['nullable', 'string'],
                'image_suggestion_id' => ['nullable', 'integer', 'exists:image_suggestions,id'],
                'image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
                'ai_article_id' => ['nullable', 'integer', 'exists:ai_articles,id'],
                'status' => ['required', 'string', 'max:50'],
            ],
        ];
    }
}
