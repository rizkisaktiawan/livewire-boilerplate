<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'name',
        'guard_name',
        'description',
    ];

    /**
     * Check if this role can be modified by the given user.
     * Admin role is always protected; non-admin users need edit-roles permission.
     */
    public function isProtectedForUser(User $user): bool
    {
        // Admin role is always protected from modification
        if ($this->name === 'Admin') {
            return true;
        }

        // User can modify roles if they have edit-roles permission
        return $user->can('edit-roles');
    }

    /**
     * Check if this role can be deleted by the given user.
     */
    public function isDeletableByUser(User $user): bool
    {
        // Admin role is always protected from deletion
        if ($this->name === 'Admin') {
            return false;
        }

        // User can delete roles if they have delete-roles permission
        return $user->can('delete-roles');
    }
}
