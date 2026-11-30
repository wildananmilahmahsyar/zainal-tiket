<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            // Nullable/default: seluruh booking lama tetap dapat dibaca.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ticket_class', 20)->nullable();
            $table->string('travel_type', 20)->nullable();
            $table->unsignedInteger('passenger_count')->default(1);
            // Manifest sementara: tidak menyentuh tabel passengers lama yang skemanya belum diperiksa.
            $table->json('passenger_manifest')->nullable();
            $table->string('payment_method', 30)->nullable();
            $table->string('payment_code', 20)->nullable()->unique();
            $table->string('checkout_token', 64)->nullable()->unique();
            $table->dateTime('payment_due_at')->nullable();
            $table->dateTime('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['payment_code']);
            $table->dropUnique(['checkout_token']);
            $table->dropColumn([
                'user_id', 'ticket_class', 'travel_type', 'passenger_count',
                'passenger_manifest', 'payment_method', 'payment_code', 'checkout_token',
                'payment_due_at', 'paid_at',
            ]);
        });
    }
};
