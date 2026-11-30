<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A4 ditambahkan nullable agar data historis tidak direkayasa.
        if (!Schema::hasColumn('survei_pengaduan', 'a4')) {
            Schema::table('survei_pengaduan', function (Blueprint $table) {
                $table->unsignedTinyInteger('a4')->nullable()->after('a3');
            });
        }

        // Pertahankan kolom lama untuk menyimpan jawaban historis.
        // Namun respon baru tidak diwajibkan mengisi c5/v5.
        if (Schema::hasColumn('survei_pengaduan', 'c5')) {
            Schema::table('survei_pengaduan', function (Blueprint $table) {
                $table->unsignedTinyInteger('c5')->nullable()->change();
            });
        }
        if (Schema::hasColumn('survei_pengaduan', 'v5')) {
            Schema::table('survei_pengaduan', function (Blueprint $table) {
                $table->unsignedTinyInteger('v5')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak dibalik otomatis untuk menjaga data historis dan
        // menghindari gagal rollback saat sudah ada NULL pada kolom c5/v5.
    }
};
