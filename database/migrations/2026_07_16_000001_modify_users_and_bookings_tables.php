<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop unique constraint on email if it exists
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['email']);
            });
        } catch (\Exception $e) {
            // Ignore if already dropped or index doesn't exist
        }

        // 2. Change column types to text if they are not already
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->text('name')->change();
                $table->text('email')->change();
            });
        } catch (\Exception $e) {
            // Ignore if already text
        }

        // 3. Add RBAC and profile fields if they do not exist
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('pelanggan')->after('password');
            }
            if (!Schema::hasColumn('users', 'nik')) {
                $table->text('nik')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->text('phone')->nullable()->after('nik');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->text('date_of_birth')->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->text('gender')->nullable()->after('date_of_birth');
            }
            if (!Schema::hasColumn('users', 'email_hash')) {
                $table->string('email_hash')->nullable()->index()->after('email');
            }
        });

        // 4. Encrypt existing users (e.g. admin)
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $rawName = $user->name;
            $rawEmail = $user->email;

            // Check if name/email are encrypted
            $isEmailEncrypted = false;
            try {
                Crypt::decryptString($rawEmail);
                $isEmailEncrypted = true;
            } catch (\Exception $e) {}

            if (!$isEmailEncrypted) {
                $encryptedEmail = Crypt::encryptString($rawEmail);
                $emailHash = hash('sha256', strtolower($rawEmail));
            } else {
                $encryptedEmail = $rawEmail;
                try {
                    $emailHash = hash('sha256', strtolower(Crypt::decryptString($rawEmail)));
                } catch (\Exception $e) {
                    $emailHash = $user->email_hash ?? hash('sha256', strtolower($user->email));
                }
            }

            $isNameEncrypted = false;
            try {
                Crypt::decryptString($rawName);
                $isNameEncrypted = true;
            } catch (\Exception $e) {}

            if (!$isNameEncrypted) {
                $encryptedName = Crypt::encryptString($rawName);
            } else {
                $encryptedName = $rawName;
            }

            // Determine role
            $decryptedEmailForRole = $rawEmail;
            if ($isEmailEncrypted) {
                try {
                    $decryptedEmailForRole = Crypt::decryptString($rawEmail);
                } catch (\Exception $e) {}
            }
            $role = (strtolower($decryptedEmailForRole) === 'admin@zainalweb.id') ? 'admin' : 'pelanggan';

            DB::table('users')->where('id', $user->id)->update([
                'name' => $encryptedName,
                'email' => $encryptedEmail,
                'email_hash' => $emailHash,
                'role' => $role,
            ]);
        }

        // Add unique constraint on email_hash if index doesn't exist
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('email_hash');
            });
        } catch (\Exception $e) {
            // Ignore if unique key already exists
        }

        // 5. Modify bookings table fields. If columns don't exist, create them. If they do, modify them to TEXT.
        if (!Schema::hasColumn('bookings', 'customer_name')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreignId('schedule_id')->nullable()->constrained();
                $table->string('booking_code')->nullable()->unique();
                $table->text('customer_name')->nullable();
                $table->text('customer_phone')->nullable();
                $table->foreignId('vehicle_category_id')->nullable()->constrained();
                $table->text('license_plate')->nullable(); 
                $table->decimal('total_price', 12, 2)->default(0.00);
                $table->string('status')->default('pending');
            });
        } else {
            try {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->text('customer_name')->change();
                    $table->text('customer_phone')->change();
                    $table->text('license_plate')->change();
                });
            } catch (\Exception $e) {
                // Ignore if change is not needed
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert bookings if they were modified
        try {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropUnique(['booking_code']);
            });
        } catch (\Exception $e) {}

        // Revert users table
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['email_hash']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['role', 'nik', 'phone', 'address', 'date_of_birth', 'gender', 'email_hash']);
                $table->string('name')->change();
                $table->string('email')->change();
                $table->unique('email');
            });
        } catch (\Exception $e) {}
    }
};
