<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->foreignId('image_suggestion_id')
                ->nullable()
                ->constrained('image_suggestions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->dropConstrainedForeignId('image_suggestion_id');
        });
    }
};
