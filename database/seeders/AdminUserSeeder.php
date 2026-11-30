<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'fia@gmail.com';
        $hash = hash('sha256', strtolower($email));
        
        $user = User::where('email_hash', $hash)->first();

        if (!$user) {
            $user = new User();
        }

        $user->name = 'Murtafia';
        $user->email = $email;
        $user->email_hash = $hash;
        $user->password = Hash::make('fia123');
        $user->role = 'admin';
        $user->email_verified_at = now();
        $user->save();
    }
}
