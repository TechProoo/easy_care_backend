<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    /** Require reference-data access to list departments. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('reference-data.view');
    }

    /** Require the same reference-data permission when opening an individual department. */
    public function view(User $user, Department $department): bool
    {
        return $user->hasPermission('reference-data.view');
    }

    /** Deny department creation through this read-only reference data policy. */
    public function create(User $user): bool
    {
        return false;
    }

    /** Deny department changes through this read-only reference data policy. */
    public function update(User $user, Department $department): bool
    {
        return false;
    }

    /** Deny department deletion through staff-facing reference data routes. */
    public function delete(User $user, Department $department): bool
    {
        return false;
    }

    /** Deny restoring a department through this policy. */
    public function restore(User $user, Department $department): bool
    {
        return false;
    }

    /** Deny permanently deleting a department through this policy. */
    public function forceDelete(User $user, Department $department): bool
    {
        return false;
    }
}
