<?php

use App\Models\User;

it('opens every module from its main menu link', function (string $module, string $route) {
    $this->actingAs(User::factory()->create());

    $this->get(route('modules.show', $module))
        ->assertRedirect(route($route));
})->with([
    ['referensi-artikel', 'article-references.index'],
    ['ai-article', 'ai-articles.index'],
    ['image-suggestions', 'image-suggestions.index'],
    ['seo-editor', 'seo-articles.index'],
]);

it('shows working links to every content menu on the dashboard', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('dashboard'))->assertOk();

    $response
        ->assertSee('Status Aplikasi')
        ->assertSee('Aktif')
        ->assertDontSee('90%')
        ->assertDontSee('aria-valuenow="90"', false);

    foreach ([
        'product-knowledge.index',
        'keywords.index',
        'article-references.index',
        'ai-articles.index',
        'image-suggestions.index',
        'seo-articles.index',
    ] as $route) {
        $response->assertSee(route($route));
    }
});
