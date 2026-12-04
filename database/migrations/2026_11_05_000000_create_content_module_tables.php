<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_references', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('url');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('keyword')->nullable();
            $table->longText('content')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        Schema::create('image_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image_url');
            $table->string('source_url')->nullable();
            $table->string('alt_text')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('seo_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('focus_keyword')->nullable();
            $table->string('slug')->nullable();
            $table->text('meta_description')->nullable();
            $table->longText('content')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_articles');
        Schema::dropIfExists('image_suggestions');
        Schema::dropIfExists('ai_articles');
        Schema::dropIfExists('article_references');
    }
};
