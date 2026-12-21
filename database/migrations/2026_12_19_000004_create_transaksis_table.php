<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel mahasiswa (nama tabelnya tanpa "s")
            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Relasi ke tabel matakuliahs
            $table->foreignId('matakuliah_id')
                ->constrained('matakuliahs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('tahun_ajaran', 9);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->decimal('nilai_angka', 5, 2)->nullable();
            $table->string('nilai_huruf', 2)->nullable();
            $table->timestamps();

            // Satu mahasiswa tidak boleh mengambil mata kuliah yang sama
            // dua kali pada tahun ajaran yang sama
            $table->unique(['mahasiswa_id', 'matakuliah_id', 'tahun_ajaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
