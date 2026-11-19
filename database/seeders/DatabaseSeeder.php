<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call Role & Permission Seeder
        $this->call(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'LOGIN',
            'description' => 'User logged in successfully.',
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subMinutes(30),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'UPDATE_PROFILE',
            'description' => 'Updated profile information and email address.',
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subMinutes(20),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'ENABLE_2FA',
            'description' => 'Enabled two-factor authentication for enhanced security.',
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subMinutes(10),
        ]);

        ActivityLog::create([
            'user_id' => null,
            'action' => 'SYSTEM_BOOT',
            'description' => 'System started and cache warmed successfully.',
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subMinutes(5),
        ]);
    }
}
