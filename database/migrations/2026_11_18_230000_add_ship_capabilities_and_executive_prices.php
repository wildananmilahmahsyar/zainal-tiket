<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ships', function (Blueprint $table): void {
            $table->string('ship_type', 100)->nullable();
            // False demi keamanan: admin harus mengonfirmasi kemampuan kendaraan tiap kapal.
            $table->boolean('supports_vehicles')->default(false);
        });

        Schema::table('schedules', function (Blueprint $table): void {
            // price_adult dan price_baby lama tetap menjadi harga kelas REGULER.
            // NULL berarti kelas EKSEKUTIF belum tersedia pada jadwal ini.
            $table->decimal('price_executive_adult', 12, 2)->nullable();
            $table->decimal('price_executive_baby', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table): void {
            $table->dropColumn(['price_executive_adult', 'price_executive_baby']);
        });

        Schema::table('ships', function (Blueprint $table): void {
            $table->dropColumn(['ship_type', 'supports_vehicles']);
        });
    }
};
