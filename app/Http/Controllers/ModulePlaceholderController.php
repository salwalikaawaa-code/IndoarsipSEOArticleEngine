<?php

namespace App\Http\Controllers;

class ModulePlaceholderController extends Controller
{
    public function __invoke(string $module)
    {
        $routes = [
            'referensi-artikel' => 'article-references.index',
            'ai-article' => 'ai-articles.index',
            'image-suggestions' => 'image-suggestions.index',
            'seo-editor' => 'seo-articles.index',
        ];

        abort_unless(isset($routes[$module]), 404);

        return redirect()->route($routes[$module]);
    }
}
