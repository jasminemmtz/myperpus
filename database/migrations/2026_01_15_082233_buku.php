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
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul');

            $table->foreignId('id_penerbit')
                  ->constrained('penerbit')
                  ->onDelete('cascade');

            $table->foreignId('id_kategori')
                  ->constrained('kategori')
                  ->onDelete('cascade');

            $table->foreignId('id_jenis')
                  ->constrained('jenis')
                  ->onDelete('cascade');

            $table->year('tahun_terbit')->nullable();
            $table->integer('stok')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
