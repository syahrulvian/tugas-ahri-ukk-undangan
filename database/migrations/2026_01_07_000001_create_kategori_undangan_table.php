<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Table already exists in database
        // This migration is a placeholder to ensure schema consistency
        if (!Schema::hasTable('kategori_undangan')) {
            Schema::create('kategori_undangan', function (Blueprint $table) {
                $table->id('id_kategori');
                $table->string('nama_kategori');
                $table->string('nama_mempelai');
                $table->date('tanggal_acara');
                $table->time('jam_acara');
                $table->string('lokasi_acara');
                $table->longText('ucapan_harapan');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_undangan');
    }
};
