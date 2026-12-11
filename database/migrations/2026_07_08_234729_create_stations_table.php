<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama pos/stasiun (Contoh: Stasiun Kupang)
            $table->decimal('latitude', 10, 8); // Titik Y (Garis Lintang)
            $table->decimal('longitude', 11, 8); // Titik X (Garis Bujur)
            $table->integer('temperature')->nullable(); // Data Suhu saat ini
            $table->string('rainfall')->nullable(); // Data Curah Hujan (Contoh: 5 mm/j)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
