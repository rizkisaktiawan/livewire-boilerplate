<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('database seeder creates roles and permissions', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Role::where('name', 'Admin')->exists())->toBeTrue()
        ->and(Permission::where('name', 'view-users')->exists())->toBeTrue();
});

test('database seeder creates a demo user outside production', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'test@example.com')->exists())->toBeTrue();
});

test('database seeder never creates demo data in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

    expect(Role::where('name', 'Admin')->exists())->toBeTrue()
        ->and(User::where('email', 'test@example.com')->exists())->toBeFalse();
});
