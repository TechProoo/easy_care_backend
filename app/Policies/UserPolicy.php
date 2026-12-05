<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /** Allow staff directory listings with global access or department access when the requester belongs to a department. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('staff.view_any')
            || ($user->department_id !== null && $user->hasPermission('staff.view_department'));
    }

    /** Use the staff directory visibility scope for individual records and return not found for records outside that scope. */
    public function view(User $user, User $model): Response
    {
        return User::query()->visibleTo($user)->whereKey($model->id)->exists()
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /** Require staff management permission to create a staff account. */
    public function create(User $user): bool
    {
        return $user->hasPermission('staff.manage');
    }

    /** Require staff management permission to update a staff account. */
    public function update(User $user, User $model): bool
    {
        return $user->hasPermission('staff.manage');
    }

    public function manageAny(User $user): bool
    {
        return $user->hasPermission('staff.manage');
    }

    public function manage(User $user, User $model): bool
    {
        return $user->hasPermission('staff.manage');
    }

    public function issuePasswordReset(User $user, User $model): bool
    {
        return $user->hasPermission('staff.manage') && $user->hasPermission('staff.reset_password');
    }

    /** Deny staff deletion through the account policy. */
    public function delete(User $user, User $model): bool
    {
        return false;
    }

    /** Deny restoring deleted staff accounts through the account policy. */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /** Deny permanent staff deletion through the account policy. */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }
}
