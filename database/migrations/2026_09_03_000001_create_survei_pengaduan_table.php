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
        Schema::create('survei_pengaduan', function (Blueprint $table) {
            $table->id();
            
            // Identitas Responden
            $table->string('nama');
            $table->string('usia'); // '<20', '20-25', '26-30', '>30'
            $table->string('jenis_kelamin'); // 'Laki-laki', 'Perempuan'
            $table->string('frekuensi_transportasi_laut'); // 'Sangat Jarang', 'Jarang', 'Cukup Sering', 'Sering', 'Sangat Sering'
            $table->string('pernah_menggunakan_web'); // 'Ya', 'Tidak'

            // Tahap 1: Awareness (3 Pertanyaan)
            $table->unsignedTinyInteger('a1');
            $table->unsignedTinyInteger('a2');
            $table->unsignedTinyInteger('a3');

            // Tahap 2: Interest (4 Pertanyaan)
            $table->unsignedTinyInteger('i1');
            $table->unsignedTinyInteger('i2');
            $table->unsignedTinyInteger('i3');
            $table->unsignedTinyInteger('i4');

            // Tahap 3: Consideration (5 Pertanyaan)
            $table->unsignedTinyInteger('c1');
            $table->unsignedTinyInteger('c2');
            $table->unsignedTinyInteger('c3');
            $table->unsignedTinyInteger('c4');
            $table->unsignedTinyInteger('c5');

            // Tahap 4: Conversion (5 Pertanyaan)
            $table->unsignedTinyInteger('v1');
            $table->unsignedTinyInteger('v2');
            $table->unsignedTinyInteger('v3');
            $table->unsignedTinyInteger('v4');
            $table->unsignedTinyInteger('v5');

            // Saran / Kritik / Pengaduan terbuka
            $table->text('saran_masukan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survei_pengaduan');
    }
};
