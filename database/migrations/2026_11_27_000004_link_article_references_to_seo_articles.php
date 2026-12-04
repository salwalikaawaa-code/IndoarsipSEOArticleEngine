<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->foreignId('seo_article_id')
                ->nullable()
                ->constrained('seo_articles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seo_article_id');
        });
    }
};
