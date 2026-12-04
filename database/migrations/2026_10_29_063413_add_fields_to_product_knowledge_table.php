
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_knowledge', function (Blueprint $table) {
            $table->string('nama_layanan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('manfaat')->nullable();
            $table->text('keywords')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('product_knowledge', function (Blueprint $table) {
            $table->dropColumn([
                'nama_layanan',
                'deskripsi',
                'manfaat',
                'keywords',
            ]);
        });
    }
};
