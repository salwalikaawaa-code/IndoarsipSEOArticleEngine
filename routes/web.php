<?php

use App\Http\Controllers\AiArticleController;
use App\Http\Controllers\ArticleReferenceController;
use App\Http\Controllers\ImageSuggestionController;
use App\Http\Controllers\KeywordController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\ProductKnowledgeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeoArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/product-knowledge/{id}/document', [ProductKnowledgeController::class, 'download'])
        ->name('product-knowledge.document');
    Route::resource('product-knowledge', ProductKnowledgeController::class)->except(['show']);

    Route::post('/keywords/import', [KeywordController::class, 'import'])->name('keywords.import');
    Route::resource('keywords', KeywordController::class)->except(['show']);

    Route::resource('referensi-artikel', ArticleReferenceController::class)
        ->except(['show'])
        ->names('article-references');
    Route::get('/artikel-ai/chat', [AiArticleController::class, 'chat'])
        ->name('ai-articles.chat');
    Route::post('/artikel-ai/chat/message', [AiArticleController::class, 'sendChatMessage'])
        ->middleware('throttle:10,1')
        ->name('ai-articles.chat.message');
    Route::post('/artikel-ai/chat/drafts', [AiArticleController::class, 'storeGeneratedDraft'])
        ->name('ai-articles.chat.drafts.store');
    Route::get('/artikel-ai/{id}/seo-editor', [AiArticleController::class, 'toSeoEditor'])
        ->name('ai-articles.to-seo-editor');
    Route::resource('artikel-ai', AiArticleController::class)->except(['show'])->names('ai-articles');
    Route::get('/saran-gambar/{id}/image', [ImageSuggestionController::class, 'image'])
        ->name('image-suggestions.image');
    Route::resource('saran-gambar', ImageSuggestionController::class)
        ->except(['show'])
        ->names('image-suggestions');
    Route::resource('seo-editor', SeoArticleController::class)->except(['show'])->names('seo-articles');

    Route::get('/modul/{module}', ModulePlaceholderController::class)
        ->whereIn('module', ['referensi-artikel', 'ai-article', 'image-suggestions', 'seo-editor'])
        ->name('modules.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
