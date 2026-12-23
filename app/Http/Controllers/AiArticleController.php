<?php

namespace App\Http\Controllers;

use App\Models\AiArticle;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AiArticleController extends ModuleCrudController
{
    public function chat(): View
    {
        return view('ai-articles.chat', [
            'aiConfigured' => filled($this->geminiApiKey()),
        ]);
    }

    public function sendChatMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:20'],
            'messages.*.role' => ['required', 'string', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:8000'],
        ]);

        foreach ($validated['messages'] as $index => $message) {
            $expectedRole = $index % 2 === 0 ? 'user' : 'assistant';
            if ($message['role'] !== $expectedRole) {
                return response()->json([
                    'message' => 'Urutan percakapan tidak valid. Silakan mulai percakapan baru.',
                ], 422);
            }
        }

        $lastMessage = $validated['messages'][array_key_last($validated['messages'])];
        if ($lastMessage['role'] !== 'user') {
            return response()->json([
                'message' => 'Kirim pesan baru untuk melanjutkan percakapan.',
            ], 422);
        }

        $apiKey = $this->geminiApiKey();
        if (! $apiKey) {
            return response()->json([
                'message' => 'AI belum dikonfigurasi. Tambahkan GEMINI_API_KEY pada file .env lalu muat ulang konfigurasi aplikasi.',
            ], 503);
        }

        try {
            $response = Http::withToken($apiKey)
                ->connectTimeout(10)
                ->timeout(60)->retry(3, 1500, throw: false)
                ->post('https://generativelanguage.googleapis.com/v1beta/openai/chat/completions', [
                    'model' => config('services.gemini.model', 'gemini-3.5-flash-lite'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Anda adalah asisten penulisan artikel SEO berbahasa Indonesia. Jawab pertanyaan pengguna dengan jelas dan ramah, bantu menyusun serta merevisi artikel sesuai arahan, dan tanyakan detail tambahan bila memang diperlukan. Jangan mengarang fakta tentang layanan atau bisnis; tandai informasi yang perlu dikonfirmasi. Gunakan struktur judul dan subjudul yang mudah dibaca saat menulis artikel.',
                        ],
                        ...$validated['messages'],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 3000,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Unable to connect to the AI article provider.', [
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Layanan AI tidak dapat dihubungi saat ini. Periksa koneksi server lalu coba lagi.',
            ], 502);
        }

        if (! $response->successful()) {
            Log::warning('The AI article provider returned an unsuccessful response.', [
                'status' => $response->status(),
            ]);

            return response()->json([
                'message' => 'Layanan AI menolak permintaan (HTTP '.$response->status().'). Periksa API key, model, atau kuota layanan.',
            ], 502);
        }

        $answer = $response->json('choices.0.message.content');
        if (! is_string($answer) || trim($answer) === '') {
            Log::warning('The AI article provider returned an empty response.');

            return response()->json([
                'message' => 'AI tidak memberikan jawaban. Silakan coba kirim pesan lagi.',
            ], 502);
        }

        return response()->json(['reply' => $answer]);
    }

    public function storeGeneratedDraft(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'keyword' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:60000'],
        ]);

        $article = AiArticle::query()->create([
            ...$validated,
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Artikel berhasil disimpan sebagai draft.',
            'edit_url' => route('ai-articles.edit', $article),
            'seo_url' => route('ai-articles.to-seo-editor', $article),
        ], 201);
    }

    public function toSeoEditor(string $id): RedirectResponse
    {
        $article = AiArticle::query()->findOrFail($id);

        return redirect()->route('seo-articles.create', ['ai_article_id' => $article->id]);
    }

    private function geminiApiKey(): ?string
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        $lowerApiKey = strtolower($apiKey);

        if ($apiKey === ''
            || str_contains($apiKey, '...')
            || str_contains($lowerApiKey, 'api_key_kamu')
            || str_contains($lowerApiKey, 'your-api-key')
            || str_contains($lowerApiKey, 'your_api_key')
            || str_contains($lowerApiKey, 'replace-me')) {
            return null;
        }

        return $apiKey;
    }

    protected function module(): array
    {
        return [
            'title' => 'AI Article Engine',
            'description' => 'Tanya jawab dan susun artikel bersama AI, lalu simpan sebagai draft atau teruskan ke SEO Article Editor.',
            'route' => 'ai-articles',
            'item_action' => [
                'route' => 'ai-articles.to-seo-editor',
                'label' => 'Buat SEO',
            ],
            'model' => AiArticle::class,
            'success_create' => 'Draft artikel berhasil disimpan.',
            'success_update' => 'Draft artikel berhasil diperbarui.',
            'success_delete' => 'Draft artikel berhasil dihapus.',
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Artikel', 'required' => true],
                ['name' => 'keyword', 'label' => 'Keyword Utama'],
                ['name' => 'content', 'label' => 'Konten Artikel', 'type' => 'textarea'],
                ['name' => 'status', 'label' => 'Status', 'default' => 'draft'],
            ],
            'rules' => [
                'title' => ['required', 'string', 'max:255'],
                'keyword' => ['nullable', 'string', 'max:255'],
                'content' => ['nullable', 'string'],
                'status' => ['required', 'string', 'max:50'],
            ],
        ];
    }
}
