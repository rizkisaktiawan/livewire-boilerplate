<?php

namespace App\Actions\Users;

use App\Models\ActivityLog;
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
     * @param  array{name: string, email: string, department_id: string|null, role_id: string|null}  $data
     * @param  string|null  $password  Only used when updating.
     */
    public function handle(array $data, ?string $editingId = null, ?string $password = null, bool $isActive = true): User
    {
        return DB::transaction(function () use ($data, $editingId, $password, $isActive): User {
            if ($editingId !== null) {
                $user = User::withTrashed()->findOrFail($editingId);

                $attributes = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'department_id' => $data['department_id'],
                    'is_active' => $isActive,
                ];

                if ($password !== null && $password !== '') {
                    $attributes['password'] = Hash::make($password);
                }

                $user->update($attributes);

                ActivityLog::create([
                    'causer_type' => User::class,
                    'causer_id' => auth()->id(),
                    'action' => 'UPDATE_USER',
                    'description' => 'Updated user: '.$user->name,
                    'ip_address' => request()->ip(),
                ]);
            } else {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make(Str::random(32)),
                    'department_id' => $data['department_id'],
                    'is_active' => $isActive,
                    'email_verified_at' => null,
                ]);

                try {
                    $token = Password::createToken($user);
                    $user->sendPasswordResetNotification($token);
                } catch (Throwable) {
                    // A broken mail driver must not block the invitation.
                }

                ActivityLog::create([
                    'causer_type' => User::class,
                    'causer_id' => auth()->id(),
                    'action' => 'INVITE_USER',
                    'description' => 'Invited user: '.$user->name.' ('.$user->email.')',
                    'ip_address' => request()->ip(),
                ]);
            }

            $role = $data['role_id'] ? Role::find($data['role_id']) : null;
            $user->syncRoles($role ? [$role] : []);

            return $user;
        });
    }
}
