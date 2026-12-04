<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

it('supports creating, updating, and deleting content module records', function (
    string $route,
    string $table,
    array $data
) {
    $this->actingAs(User::factory()->create());

    $this->post(route($route.'.store'), $data)
        ->assertRedirect(route($route.'.index'));
    $this->assertDatabaseHas($table, $data);

    $record = DB::table($table)->first();
    $this->get(route($route.'.edit', $record->id))->assertOk();

    $updatedData = [...$data, 'title' => 'Updated test article'];
    $this->put(route($route.'.update', $record->id), $updatedData)
        ->assertRedirect(route($route.'.index'));
    $this->assertDatabaseHas($table, ['id' => $record->id, 'title' => 'Updated test article']);

    $this->delete(route($route.'.destroy', $record->id))
        ->assertRedirect(route($route.'.index'));
    $this->assertDatabaseMissing($table, ['id' => $record->id]);
})->with([
    'article references' => [
        'article-references',
        'article_references',
        [
            'title' => 'Test reference',
            'url' => 'https://example.com/artikel-yang-dibuat',
            'focus_keyword' => 'reference keyword',
            'meta_description' => 'Reference meta description',
            'content' => 'Reference article content',
        ],
    ],
    'AI article drafts' => [
        'ai-articles',
        'ai_articles',
        ['title' => 'Test draft', 'keyword' => 'test keyword', 'content' => 'Draft content', 'status' => 'draft'],
    ],
    'SEO articles' => [
        'seo-articles',
        'seo_articles',
        [
            'title' => 'Test SEO article',
            'focus_keyword' => 'test keyword',
            'slug' => 'test-seo-article',
            'meta_description' => 'Test meta description',
            'content' => 'Article content',
            'status' => 'draft',
        ],
    ],
]);

it('supports uploading, replacing, and deleting image suggestions from the computer', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $data = [
        'image' => UploadedFile::fake()->image('suggestion.jpg'),
    ];

    $this->post(route('image-suggestions.store'), $data)
        ->assertRedirect(route('image-suggestions.index'));

    $record = DB::table('image_suggestions')->first();
    expect($record->image_url)->toBeNull();
    expect($record->source_url)->toBeNull();
    expect($record->title)->toBe('Foto');
    expect($record->alt_text)->toBeNull();
    expect($record->notes)->toBeNull();
    expect($record->image_name)->toBe('suggestion.jpg');
    Storage::disk('local')->assertExists($record->image_path);

    $this->get(route('image-suggestions.image', $record->id))
        ->assertOk()
        ->assertHeader('content-type', 'image/jpeg');

    $this->get(route('image-suggestions.edit', $record->id))
        ->assertOk()
        ->assertSee('Foto')
        ->assertDontSee('URL Sumber')
        ->assertDontSee('URL Gambar')
        ->assertDontSee('Nama Gambar')
        ->assertDontSee('Teks Alternatif')
        ->assertDontSee('Catatan');

    $previousPath = $record->image_path;
    $this->put(route('image-suggestions.update', $record->id), [])
        ->assertRedirect(route('image-suggestions.index'));
    Storage::disk('local')->assertExists($previousPath);
    expect(DB::table('image_suggestions')->find($record->id)->image_path)->toBe($previousPath);

    $this->put(route('image-suggestions.update', $record->id), [
        'image' => UploadedFile::fake()->image('replacement.png'),
    ])->assertRedirect(route('image-suggestions.index'));

    $updated = DB::table('image_suggestions')->find($record->id);
    expect($updated->image_name)->toBe('replacement.png');
    Storage::disk('local')->assertMissing($previousPath);
    Storage::disk('local')->assertExists($updated->image_path);

    $this->delete(route('image-suggestions.destroy', $record->id))
        ->assertRedirect(route('image-suggestions.index'));
    $this->assertDatabaseMissing('image_suggestions', ['id' => $record->id]);
    Storage::disk('local')->assertMissing($updated->image_path);
});

it('requires a valid computer image upload for image suggestions', function () {
    $this->actingAs(User::factory()->create());

    $this->from(route('image-suggestions.create'))
        ->post(route('image-suggestions.store'), [
            'image_url' => 'https://example.com/image.jpg',
            'source_url' => 'https://example.com',
        ])
        ->assertSessionHasErrors('image');

    $this->from(route('image-suggestions.create'))
        ->post(route('image-suggestions.store'), [
            'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])
        ->assertSessionHasErrors('image');
});

it('transfers an AI draft into the SEO editor and links a selected photo', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $this->post(route('image-suggestions.store'), [
        'image' => UploadedFile::fake()->image('article-photo.jpg'),
    ])->assertRedirect(route('image-suggestions.index'));
    $photo = DB::table('image_suggestions')->first();

    $this->post(route('ai-articles.store'), [
        'title' => 'Draft title',
        'keyword' => 'focus phrase',
        'content' => 'Draft content for the SEO article.',
        'status' => 'draft',
    ])->assertRedirect(route('ai-articles.index'));
    $draft = DB::table('ai_articles')->first();

    $this->get(route('ai-articles.to-seo-editor', $draft->id))
        ->assertRedirect(route('seo-articles.create', ['ai_article_id' => $draft->id]));
    $this->get(route('seo-articles.create', ['ai_article_id' => $draft->id]))
        ->assertOk()
        ->assertSee('value="Draft title"', false)
        ->assertSee('value="focus phrase"', false)
        ->assertSee('Draft content for the SEO article.');

    $this->post(route('seo-articles.store'), [
        'ai_article_id' => $draft->id,
        'title' => 'Draft title',
        'focus_keyword' => 'focus phrase',
        'content' => 'Draft content for the SEO article.',
        'status' => 'draft',
        'image_suggestion_id' => $photo->id,
    ])->assertRedirect(route('seo-articles.index'));

    $seoArticle = DB::table('seo_articles')->first();
    expect($seoArticle->ai_article_id)->toBe($draft->id);
    expect($seoArticle->image_suggestion_id)->toBe($photo->id);
    expect($seoArticle->focus_keyword)->toBe('focus phrase');
});

it('saves a newly uploaded photo from the SEO editor into image suggestions', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $this->post(route('seo-articles.store'), [
        'title' => 'SEO article with a new photo',
        'status' => 'draft',
        'image_upload' => UploadedFile::fake()->image('new-photo.webp'),
    ])->assertRedirect(route('seo-articles.index'));

    $seoArticle = DB::table('seo_articles')->first();
    $photo = DB::table('image_suggestions')->find($seoArticle->image_suggestion_id);

    expect($photo)->not->toBeNull();
    expect($photo->title)->toBe('Foto');
    expect($photo->alt_text)->toBeNull();
    expect($photo->notes)->toBeNull();
    expect($photo->image_name)->toBe('new-photo.webp');
    Storage::disk('local')->assertExists($photo->image_path);
});

it('saves a newly uploaded photo from an article reference into image suggestions', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $this->post(route('article-references.store'), [
        'title' => 'Photo reference',
        'url' => 'https://example.com/photo-reference',
        'focus_keyword' => 'reference photo',
        'meta_description' => 'Article reference with a photo.',
        'content' => 'The article reference content.',
        'image_upload' => UploadedFile::fake()->image('reference-photo.png'),
    ])->assertRedirect(route('article-references.index'));

    $reference = DB::table('article_references')->first();
    $photo = DB::table('image_suggestions')->find($reference->image_suggestion_id);
    $seoArticle = DB::table('seo_articles')->find($reference->seo_article_id);

    expect($photo)->not->toBeNull();
    expect($photo->title)->toBe('Foto');
    expect($photo->image_name)->toBe('reference-photo.png');
    expect($reference->focus_keyword)->toBe('reference photo');
    expect($reference->meta_description)->toBe('Article reference with a photo.');
    expect($reference->content)->toBe('The article reference content.');
    expect($seoArticle)->not->toBeNull();
    expect($seoArticle->title)->toBe('Photo reference');
    expect($seoArticle->focus_keyword)->toBe('reference photo');
    expect($seoArticle->meta_description)->toBe('Article reference with a photo.');
    expect($seoArticle->content)->toBe('The article reference content.');
    expect($seoArticle->image_suggestion_id)->toBe($photo->id);
    Storage::disk('local')->assertExists($photo->image_path);

    $this->get(route('article-references.index'))
        ->assertOk()
        ->assertSee(route('image-suggestions.image', $photo->id));
    $this->get(route('seo-articles.index'))
        ->assertOk()
        ->assertSee('Photo reference');

    $this->put(route('article-references.update', $reference->id), [
        'title' => 'Updated reference article',
        'url' => $reference->url,
        'focus_keyword' => 'updated keyword',
        'meta_description' => 'Updated meta description.',
        'content' => 'Updated article content.',
        'image_suggestion_id' => $photo->id,
    ])->assertRedirect(route('article-references.index'));

    $updatedReference = DB::table('article_references')->find($reference->id);
    expect($updatedReference->seo_article_id)->toBe($seoArticle->id);
    expect(DB::table('seo_articles')->count())->toBe(1);
    $this->assertDatabaseHas('seo_articles', [
        'id' => $seoArticle->id,
        'title' => 'Updated reference article',
        'focus_keyword' => 'updated keyword',
        'content' => 'Updated article content.',
    ]);
});

it('does not show a URL field when creating an article reference', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('article-references.create'))
        ->assertOk()
        ->assertSee('name="url"', false)
        ->assertSee('URL Artikel')
        ->assertSee('Judul Artikel')
        ->assertDontSee('name="notes"', false)
        ->assertDontSee('Catatan')
        ->assertSee('Keyword')
        ->assertSee('Meta Description')
        ->assertSee('Isi Artikel');
});

it('supports creating, updating, and deleting product knowledge', function () {
    $this->actingAs(User::factory()->create());
    $data = [
        'input_mode' => 'manual',
        'nama_layanan' => 'Test service',
        'deskripsi' => 'Service description',
        'manfaat' => 'Service benefits',
        'keywords' => 'service, test',
    ];

    $this->post(route('product-knowledge.store'), $data)
        ->assertRedirect(route('product-knowledge.index'));
    $this->assertDatabaseHas('product_knowledge', [
        'nama_layanan' => $data['nama_layanan'],
        'deskripsi' => $data['deskripsi'],
        'manfaat' => $data['manfaat'],
        'keywords' => $data['keywords'],
    ]);

    $record = DB::table('product_knowledge')->first();
    $this->get(route('product-knowledge.edit', $record->id))->assertOk();

    $this->put(route('product-knowledge.update', $record->id), [...$data, 'nama_layanan' => 'Updated service'])
        ->assertRedirect(route('product-knowledge.index'));
    $this->assertDatabaseHas('product_knowledge', ['id' => $record->id, 'nama_layanan' => 'Updated service']);

    $this->delete(route('product-knowledge.destroy', $record->id))
        ->assertRedirect(route('product-knowledge.index'));
    $this->assertDatabaseMissing('product_knowledge', ['id' => $record->id]);
});

it('allows product knowledge to be created from PDF and Word documents', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $document = UploadedFile::fake()->createWithContent('product-guide.pdf', '%PDF-1.4 test document');
    $this->post(route('product-knowledge.store'), [
        'input_mode' => 'document',
        'document' => $document,
    ])->assertRedirect(route('product-knowledge.index'));

    $record = DB::table('product_knowledge')->where('nama_layanan', 'product guide')->first();
    expect($record)->not->toBeNull();
    expect($record->file_name)->toBe('product-guide.pdf');
    expect($record->nama_layanan)->toBe('product guide');
    expect($record->deskripsi)->toBeNull();
    expect($record->manfaat)->toBeNull();
    expect($record->keywords)->toBeNull();
    Storage::disk('local')->assertExists($record->file_path);

    $this->get(route('product-knowledge.document', $record->id))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=product-guide.pdf');

    $this->put(route('product-knowledge.update', $record->id), [
        'input_mode' => 'document',
    ])->assertRedirect(route('product-knowledge.index'));
    $this->assertDatabaseHas('product_knowledge', [
        'id' => $record->id,
        'nama_layanan' => 'product guide',
        'file_path' => $record->file_path,
    ]);

    $this->get(route('product-knowledge.edit', $record->id))
        ->assertOk()
        ->assertSee('product-guide.pdf');

    $wordDocument = UploadedFile::fake()
        ->create('product-guide.docx', 10)
        ->mimeType('application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    $this->post(route('product-knowledge.store'), [
        'input_mode' => 'document',
        'document' => $wordDocument,
    ])->assertRedirect(route('product-knowledge.index'));
    $this->assertDatabaseHas('product_knowledge', [
        'nama_layanan' => 'product guide',
        'file_name' => 'product-guide.docx',
    ]);
});

it('validates manual details and requires a supported file in upload mode', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());

    $this->from(route('product-knowledge.create'))
        ->post(route('product-knowledge.store'), ['input_mode' => 'manual'])
        ->assertSessionHasErrors(['nama_layanan', 'deskripsi']);

    $this->from(route('product-knowledge.create'))
        ->post(route('product-knowledge.store'), [
            'input_mode' => 'document',
            'document' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])
        ->assertSessionHasErrors('document');
});

it('shows manual and file-only input options for product knowledge', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('product-knowledge.create'))
        ->assertOk()
        ->assertSee('Isi Manual')
        ->assertSee('Unggah File')
        ->assertSee('nama file');
});
