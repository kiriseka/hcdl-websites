<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:User');
    }

    /**
     * Only super admins may change a super admin's account, so an admin cannot take one over.
     */
    public function update(AuthUser $authUser, User $user): bool
    {
        return $authUser->can('Update:User') && ! $this->isProtectedSuperAdmin($authUser, $user);
    }

    /**
     * Nobody deletes their own account, and only super admins delete a super admin.
     */
    public function delete(AuthUser $authUser, User $user): bool
    {
        return $authUser->can('Delete:User')
            && ! $authUser->is($user)
            && ! $this->isProtectedSuperAdmin($authUser, $user);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:User');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:User');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:User');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:User');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:User');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:User');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:User');
    }

    private function isProtectedSuperAdmin(AuthUser $authUser, User $user): bool
    {
        $superAdmin = config('filament-shield.super_admin.name');

        return $user->hasRole($superAdmin) && ! $authUser->hasRole($superAdmin);
    }
}
