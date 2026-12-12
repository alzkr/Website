<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar desa/kelurahan (adm4) di Pulau Sumba, diisi dari API wilayah BMKG
 * lewat `php artisan bmkg:sync-wilayah`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah', function (Blueprint $table) {
            $table->string('adm4', 20)->primary();   // kode desa, mis. 53.11.16.1004
            $table->string('adm3', 20)->index();     // kode kecamatan
            $table->string('adm2', 20)->index();     // kode kabupaten
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('desa');
            $table->decimal('lat', 10, 7);
            $table->decimal('lon', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah');
    }
};
