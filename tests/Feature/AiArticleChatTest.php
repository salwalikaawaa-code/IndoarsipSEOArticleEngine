<?php

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

it('shows the AI chat page to authenticated users', function () {
    config(['services.openai.api_key' => null]);
    $this->actingAs(User::factory()->create());

    $this->get(route('ai-articles.chat'))
        ->assertOk()
        ->assertSee('Chat AI Artikel')
        ->assertSee('OPENAI_API_KEY')
        ->assertSee('Konfigurasi API diperlukan');
});

it('sends chat history to the configured AI provider', function () {
    config([
        'services.openai.api_key' => 'sk-test-key',
        'services.openai.model' => 'test-model',
    ]);
    Http::fake([
        'api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [
                ['message' => ['content' => 'Berikut ide artikelnya.']],
            ],
        ]),
    ]);
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Bantu buat ide artikel.'],
        ],
    ])->assertOk()->assertJsonPath('reply', 'Berikut ide artikelnya.');

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.openai.com/v1/chat/completions'
        && $request->hasHeader('Authorization', 'Bearer sk-test-key')
        && $request['model'] === 'test-model'
        && $request['messages'][1]['content'] === 'Bantu buat ide artikel.');
});

it('reports when the AI provider is not configured', function () {
    config(['services.openai.api_key' => null]);
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Halo'],
        ],
    ])->assertStatus(503)
        ->assertJsonPath('message', 'AI belum dikonfigurasi. Tambahkan OPENAI_API_KEY pada file .env lalu muat ulang konfigurasi aplikasi.');
});

it('treats a non-OpenAI key value as unconfigured', function () {
    config(['services.openai.api_key' => 'API_KEY_Indoarsip SEO Article Engine']);
    $this->actingAs(User::factory()->create());

    $this->get(route('ai-articles.chat'))
        ->assertOk()
        ->assertSee('Konfigurasi API diperlukan');

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Halo'],
        ],
    ])->assertStatus(503)
        ->assertJsonPath('message', 'AI belum dikonfigurasi. Tambahkan OPENAI_API_KEY pada file .env lalu muat ulang konfigurasi aplikasi.');
});

it('treats a masked API key as unconfigured', function () {
    config(['services.openai.api_key' => 'sk-proj-...d7QA']);
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Halo'],
        ],
    ])->assertStatus(503)
        ->assertJsonPath('message', 'AI belum dikonfigurasi. Tambahkan OPENAI_API_KEY pada file .env lalu muat ulang konfigurasi aplikasi.');
});

it('treats placeholder API keys as unconfigured', function () {
    config(['services.openai.api_key' => 'sk-proj-API_KEY_KAMU']);
    $this->actingAs(User::factory()->create());

    $this->get(route('ai-articles.chat'))
        ->assertOk()
        ->assertSee('Konfigurasi API diperlukan');

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Halo'],
        ],
    ])->assertStatus(503)
        ->assertJsonPath('message', 'AI belum dikonfigurasi. Tambahkan OPENAI_API_KEY pada file .env lalu muat ulang konfigurasi aplikasi.');
});

it('rejects invalid chat message order', function () {
    config(['services.openai.api_key' => 'sk-test-key']);
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'assistant', 'content' => 'Jawaban yang tidak diminta'],
        ],
    ])->assertStatus(422)
        ->assertJsonPath('message', 'Urutan percakapan tidak valid. Silakan mulai percakapan baru.');
});

it('reports provider errors without exposing provider response details', function () {
    config(['services.openai.api_key' => 'sk-test-key']);
    Http::fake([
        'api.openai.com/v1/chat/completions' => Http::response([
            'error' => ['message' => 'Sensitive provider response'],
        ], 401),
    ]);
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ai-articles.chat.message'), [
        'messages' => [
            ['role' => 'user', 'content' => 'Halo'],
        ],
    ])->assertStatus(502)
        ->assertJsonMissing(['message' => 'Sensitive provider response'])
        ->assertJsonPath('message', 'Layanan AI menolak permintaan (HTTP 401). Periksa API key, model, atau kuota layanan.');
});

it('saves an AI response as an editable draft', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->postJson(route('ai-articles.chat.drafts.store'), [
        'title' => 'Panduan Mengarsipkan Dokumen',
        'keyword' => 'jasa arsip dokumen',
        'content' => "# Panduan Mengarsipkan Dokumen\n\nKonten artikel.",
    ])->assertCreated()
        ->assertJsonPath('message', 'Artikel berhasil disimpan sebagai draft.')
        ->assertJsonPath('edit_url', route('ai-articles.edit', 1));

    $this->assertDatabaseHas('ai_articles', [
        'title' => 'Panduan Mengarsipkan Dokumen',
        'keyword' => 'jasa arsip dokumen',
        'content' => "# Panduan Mengarsipkan Dokumen\n\nKonten artikel.",
        'status' => 'draft',
    ]);
    expect(DB::table('ai_articles')->count())->toBe(1);
    expect($response->json('seo_url'))->toBe(route('ai-articles.to-seo-editor', 1));
});
