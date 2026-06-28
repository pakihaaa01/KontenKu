<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Check if admin already exists
        $existingAdmin = DB::table('users')->where('email', 'admin@kontenku.com')->first();
        
        if (!$existingAdmin) {
            $adminId = DB::table('users')->insertGetId([
                'name' => 'Administrator',
                'email' => 'admin@kontenku.com',
                'password' => Hash::make('Admin123!'),
                'google_id' => null,
                'role' => 'admin',
                'photo_profile' => 'profiles/admin.jpg',
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->command->info("Admin user created successfully!");
            $this->command->info("Email: admin@kontenku.com");
            $this->command->info("Password: Admin123!");
            $this->command->info("User ID: $adminId");
        } else {
            $this->command->info("Admin user already exists!");
            $this->command->info("Email: admin@kontenku.com");
        }
    }
}
