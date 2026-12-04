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
            $table->string('image_url')->nullable()->change();
            $table->string('image_path')->nullable();
            $table->string('image_name')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('image_suggestions')->whereNull('image_url')->update(['image_url' => '']);

        Schema::table('image_suggestions', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'image_name']);
            $table->string('image_url')->nullable(false)->change();
        });
    }
};
