<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matakuliahs', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel prodis
            $table->foreignId('prodi_id')
                ->constrained('prodis')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Relasi ke tabel dosens
            $table->foreignId('dosen_id')
                ->constrained('dosens')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('kode_mk', 20)->unique();
            $table->string('nama_mk', 100);
            $table->integer('sks');
            $table->integer('semester');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matakuliahs');
    }
};
