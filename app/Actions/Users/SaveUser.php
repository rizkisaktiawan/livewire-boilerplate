<?php

namespace App\Actions\Users;

use App\Actions\ActivityLog\RecordActivity;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class SaveUser
{
    /**
     * Create or update a user, sync their role and write the audit entry.
     *
     * @param  array{name: string, email: string, department_id: string|null, business_unit_id: string|null, role_id: string|null}  $data
     */
    public function handle(array $data, ?string $editingId = null, ?bool $isActive = true): User
    {
        $isActive = $isActive ?? true;

        return DB::transaction(function () use ($data, $editingId, $isActive): User {
            if ($editingId !== null) {
                $user = User::withTrashed()->findOrFail($editingId);

                $attributes = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'department_id' => $data['department_id'],
                    'business_unit_id' => $data['business_unit_id'] ?? null,
                    'is_active' => $isActive,
                ];

                $user->update($attributes);
            } else {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make(Str::random(32)),
                    'department_id' => $data['department_id'],
                    'business_unit_id' => $data['business_unit_id'] ?? null,
                    'is_active' => $isActive,
                    'email_verified_at' => null,
                ]);

                try {
                    $token = Password::createToken($user);
                    $user->sendPasswordResetNotification($token);
                } catch (Throwable) {
                    // A broken mail driver must not block the invitation.
                }
            }

            $previousRoles = $user->getRoleNames()->all();
            $role = $data['role_id'] ? Role::find($data['role_id']) : null;
            $user->syncRoles($role ? [$role] : []);
            $user->unsetRelation('roles');
            $newRoles = $user->getRoleNames()->all();

            $added = array_values(array_diff($newRoles, $previousRoles));
            $removed = array_values(array_diff($previousRoles, $newRoles));

            if ($added !== [] || $removed !== []) {
                app(RecordActivity::class)->handle(
                    'SYNC_ROLES',
                    'Updated roles for user: '.$user->name,
                    $user,
                    ['added' => $added, 'removed' => $removed],
                );
            }

            return $user;
        });
    }
}
