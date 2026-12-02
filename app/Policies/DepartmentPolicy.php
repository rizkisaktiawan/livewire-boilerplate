<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-departments');
    }

    public function view(User $user, Department $department): bool
    {
        return $user->can('view-departments');
    }

    public function create(User $user): bool
    {
        return $user->can('create-departments');
    }

    public function update(User $user, Department $department): bool
    {
        return $user->can('update-departments');
    }

    public function delete(User $user, Department $department): bool
    {
        return $user->can('delete-departments');
    }

    public function restore(User $user, Department $department): bool
    {
        return $user->can('delete-departments');
    }

    public function forceDelete(User $user, Department $department): bool
    {
        return $user->can('delete-departments');
    }
}
