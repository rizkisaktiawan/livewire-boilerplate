<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory, HasUlids, LogsActivity, SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'guard_name', 'description'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName) => "Role model has been {$eventName}");
    }

    protected $fillable = [
        'name',
        'guard_name',
        'description',
    ];

    /**
     * Check if this role can be modified by the given user.
     * Admin role is always protected; non-admin roles require the user to have the edit-roles permission.
     */
    public function isProtectedForUser(?User $user): bool
    {
        // Admin role is always protected from modification
        if ($this->name === 'Admin') {
            return true;
        }

        // If user does not have edit-roles permission, then the role is protected (cannot be modified)
        return ! ($user?->can('edit-roles') ?? false);
    }

    /**
     * Check if this role can be deleted by the given user.
     */
    public function isDeletableByUser(?User $user): bool
    {
        // Admin role is always protected from deletion
        if ($this->name === 'Admin') {
            return false;
        }

        // User can delete roles if they have delete-roles permission
        return $user?->can('delete-roles') ?? false;
    }
}
