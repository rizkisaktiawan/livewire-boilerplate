<?php

use App\Actions\Departments\SaveDepartment;
use App\Livewire\ActivityLogs;
use App\Livewire\Department\Index as DepartmentIndex;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;
use Livewire\Livewire;

test('creating a department writes one unified activity row shown in the viewer', function () {
    $admin = actingAsAdmin();
    ActivityLog::query()->delete();

    $department = app(SaveDepartment::class)->handle([
        'name' => 'Finance',
        'description' => 'Finance department',
        'parent_id' => null,
    ]);

    $logs = ActivityLog::where('subject_id', $department->id)
        ->where('subject_type', Department::class)
        ->get();

    expect($logs)->toHaveCount(1);

    $log = $logs->first();

    expect($log->action)->toBe('CREATE_DEPARTMENT')
        ->and($log->event)->toBe('created')
        ->and($log->causer_id)->toBe($admin->id)
        ->and($log->ip_address)->not->toBeNull();

    Livewire::test(ActivityLogs::class)
        ->assertSee('CREATE_DEPARTMENT');
});

test('user logs never expose password or two-factor secrets', function () {
    $user = User::factory()->create([
        'password' => 'hashed-secret-value',
        'two_factor_secret' => 'encrypted-two-factor-secret',
        'two_factor_recovery_codes' => 'encrypted-recovery-codes',
    ]);

    $created = ActivityLog::where('subject_id', $user->id)
        ->where('event', 'created')
        ->firstOrFail();

    $payload = json_encode($created->attribute_changes);

    expect($payload)->not->toContain('password')
        ->and($payload)->not->toContain('two_factor_secret')
        ->and($payload)->not->toContain('two_factor_recovery_codes');

    $user->update(['password' => 'another-hashed-secret']);

    expect(ActivityLog::where('subject_id', $user->id)->where('event', 'updated')->exists())->toBeFalse();

    $user->update(['name' => 'Changed Name']);

    $updated = ActivityLog::where('subject_id', $user->id)
        ->where('event', 'updated')
        ->firstOrFail();

    $updatedPayload = json_encode($updated->attribute_changes);

    expect($updatedPayload)->not->toContain('password')
        ->and($updatedPayload)->toContain('Changed Name');
});

test('bulk delete of departments is recorded per model', function () {
    $admin = actingAsAdmin();
    $departments = Department::factory()->count(2)->create();
    ActivityLog::query()->delete();

    Livewire::test(DepartmentIndex::class)
        ->set('selected', $departments->pluck('id')->all())
        ->call('bulkDelete');

    foreach ($departments as $department) {
        expect(ActivityLog::where('action', 'DELETE_DEPARTMENT')
            ->where('subject_id', $department->id)
            ->where('causer_id', $admin->id)
            ->exists())->toBeTrue();
    }
});

test('authentication events are recorded with action and ip address', function () {
    $user = User::factory()->create();

    event(new Login('web', $user, false));
    event(new Logout('web', $user));
    event(new Failed('web', null, ['email' => 'ghost@example.com', 'password' => 'do-not-store']));
    event(new PasswordReset($user));
    event(new TwoFactorAuthenticationEnabled($user));
    event(new TwoFactorAuthenticationDisabled($user));

    expect(ActivityLog::where('action', 'LOGIN')->where('causer_id', $user->id)->first()?->ip_address)->not->toBeNull()
        ->and(ActivityLog::where('action', 'LOGOUT')->where('causer_id', $user->id)->exists())->toBeTrue()
        ->and(ActivityLog::where('action', 'PASSWORD_RESET')->where('subject_id', $user->id)->exists())->toBeTrue()
        ->and(ActivityLog::where('action', 'ENABLE_2FA')->where('subject_id', $user->id)->exists())->toBeTrue()
        ->and(ActivityLog::where('action', 'DISABLE_2FA')->where('subject_id', $user->id)->exists())->toBeTrue();

    $failed = ActivityLog::where('action', 'LOGIN_FAILED')->firstOrFail();

    expect($failed->properties->get('email'))->toBe('ghost@example.com')
        ->and(json_encode($failed->properties))->not->toContain('do-not-store');
});
