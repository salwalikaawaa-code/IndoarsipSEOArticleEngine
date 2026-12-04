<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('image_suggestions', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
        });

        Schema::table('seo_articles', function (Blueprint $table) {
            $table->foreignId('ai_article_id')
                ->nullable()
                ->constrained('ai_articles')
                ->nullOnDelete();
            $table->foreignId('image_suggestion_id')
                ->nullable()
                ->constrained('image_suggestions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seo_articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ai_article_id');
            $table->dropConstrainedForeignId('image_suggestion_id');
        });

        DB::table('image_suggestions')
            ->whereNull('title')
            ->update(['title' => '']);

        Schema::table('image_suggestions', function (Blueprint $table) {
            $table->string('title')->nullable(false)->change();
        });
    }
};
