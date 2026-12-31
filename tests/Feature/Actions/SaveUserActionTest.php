<?php

use App\Actions\Users\SaveUser;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;

test('it creates a user and writes an audit entry', function () {
    actingAsAdmin();

    $department = Department::factory()->create();
    $role = Role::factory()->create();

    $user = app(SaveUser::class)->handle([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'department_id' => $department->id,
        'role_id' => $role->id,
    ]);

    expect($user->department_id)->toBe($department->id)
        ->and($user->hasRole($role))->toBeTrue()
        ->and(ActivityLog::where('action', 'CREATE_USER')->where('subject_id', $user->id)->where('causer_id', auth()->id())->exists())->toBeTrue()
        ->and(ActivityLog::where('action', 'SYNC_ROLES')->where('subject_id', $user->id)->where('causer_id', auth()->id())->exists())->toBeTrue();
});

test('it updates a user and keeps the role in sync', function () {
    actingAsAdmin();

    $user = User::factory()->create(['name' => 'Old Name', 'is_active' => true]);
    $role = Role::factory()->create();

    app(SaveUser::class)->handle([
        'name' => 'New Name',
        'email' => $user->email,
        'department_id' => null,
        'role_id' => $role->id,
    ], $user->id, false);

    $user->refresh();

    expect($user->name)->toBe('New Name')
        ->and($user->is_active)->toBeFalse()
        ->and($user->hasRole($role))->toBeTrue();
});
