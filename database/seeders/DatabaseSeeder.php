<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(BusinessUnitSeeder::class);

        // Demo data must never reach a production database.
        if (app()->isProduction()) {
            return;
        }

        $user = User::updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        $user->assignRole('Admin');

        activity()
            ->causedBy($user)
            ->tap(function ($activity) {
                $activity->action = 'LOGIN';
                $activity->ip_address = '127.0.0.1';
                $activity->created_at = now()->subMinutes(30);
                $activity->updated_at = now()->subMinutes(30);
            })
            ->log('User logged in successfully.');

        activity()
            ->causedBy($user)
            ->tap(function ($activity) {
                $activity->action = 'UPDATE_PROFILE';
                $activity->ip_address = '127.0.0.1';
                $activity->created_at = now()->subMinutes(20);
                $activity->updated_at = now()->subMinutes(20);
            })
            ->log('Updated profile information and email address.');

        activity()
            ->causedBy($user)
            ->tap(function ($activity) {
                $activity->action = 'ENABLE_2FA';
                $activity->ip_address = '127.0.0.1';
                $activity->created_at = now()->subMinutes(10);
                $activity->updated_at = now()->subMinutes(10);
            })
            ->log('Enabled two-factor authentication for enhanced security.');

        activity()
            ->tap(function ($activity) {
                $activity->action = 'SYSTEM_BOOT';
                $activity->ip_address = '127.0.0.1';
                $activity->created_at = now()->subMinutes(5);
                $activity->updated_at = now()->subMinutes(5);
            })
            ->log('System started and cache warmed successfully.');
    }
}
