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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_anggota')
                ->constrained('anggotas') // ❗ SAMA DENGAN TABEL
                ->cascadeOnDelete();

            $table->date('tgl_pinjam');
            $table->date('tgl_jatuh_tempo');
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])
                ->default('dipinjam');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
