<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modify schedule_vehicle_prices table
        Schema::table('schedule_vehicle_prices', function (Blueprint $table) {
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_category_id')->constrained()->cascadeOnDelete();
            $table->decimal('price', 12, 2);
        });

        // Seed default vehicle prices for the 3 existing schedules
        // Category 1: Pejalan Kaki (Rp 0)
        // Category 2: Motor (Rp 50,000 / Rp 75,000 / Rp 150,000)
        // Category 3: Mobil Pribadi (Rp 200,000 / Rp 300,000 / Rp 600,000)
        // Category 4: Mobil Pick-up (Rp 250,000 / Rp 350,000 / Rp 700,000)
        // Category 5: Bus Sedang (Rp 500,000 / Rp 700,000 / Rp 1,500,000)
        $vehiclePrices = [
            1 => [ // KM PANTOKRATOR
                1 => 0.00,
                2 => 50000.00,
                3 => 200000.00,
                4 => 250000.00,
                5 => 500000.00,
            ],
            2 => [ // KM CATTLEYA EXPRESS
                1 => 0.00,
                2 => 75000.00,
                3 => 300000.00,
                4 => 350000.00,
                5 => 700000.00,
            ],
            3 => [ // KM CATTLEYA EXPRESS (Pare-Tarakan)
                1 => 0.00,
                2 => 150000.00,
                3 => 600000.00,
                4 => 700000.00,
                5 => 1500000.00,
            ],
        ];

        foreach ($vehiclePrices as $scheduleId => $categories) {
            // Check if schedule exists before seeding
            if (DB::table('schedules')->where('id', $scheduleId)->exists()) {
                foreach ($categories as $catId => $price) {
                    if (DB::table('vehicle_categories')->where('id', $catId)->exists()) {
                        DB::table('schedule_vehicle_prices')->insert([
                            'schedule_id' => $scheduleId,
                            'vehicle_category_id' => $catId,
                            'price' => $price,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }

        // 2. Add digital_signature column to passengers table
        Schema::table('passengers', function (Blueprint $table) {
            $table->text('digital_signature')->nullable()->after('type');
        });

        // 3. Create ticket_scans table
        Schema::create('ticket_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passenger_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('scanned_at');
            $table->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('validation_result');
            $table->text('scanned_payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_scans');

        Schema::table('passengers', function (Blueprint $table) {
            $table->dropColumn(['digital_signature']);
        });

        Schema::table('schedule_vehicle_prices', function (Blueprint $table) {
            $table->dropForeign(['schedule_id']);
            $table->dropForeign(['vehicle_category_id']);
            $table->dropColumn(['schedule_id', 'vehicle_category_id', 'price']);
        });
    }
};
