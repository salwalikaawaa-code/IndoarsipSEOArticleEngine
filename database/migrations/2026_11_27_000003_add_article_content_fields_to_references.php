<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->string('focus_keyword')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->longText('content')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->dropColumn(['focus_keyword', 'meta_description', 'content']);
        });
    }
};
