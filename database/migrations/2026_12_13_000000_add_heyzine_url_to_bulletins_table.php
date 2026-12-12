<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buletin bisa berupa flipbook Heyzine, PDF, atau keduanya.
     * Karena itu kolom file PDF dibuat tidak wajib.
     */
    public function up(): void
    {
        Schema::table('bulletins', function (Blueprint $table) {
            $table->string('heyzine_url')->nullable()->after('cover_image');
            $table->string('file')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropColumn('heyzine_url');
        });
    }
};
