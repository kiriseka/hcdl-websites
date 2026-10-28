<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ProjectGroup;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ProjectGroupPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProjectGroup');
    }

    public function view(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('View:ProjectGroup');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProjectGroup');
    }

    public function update(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('Update:ProjectGroup');
    }

    public function delete(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('Delete:ProjectGroup');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProjectGroup');
    }

    public function restore(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('Restore:ProjectGroup');
    }

    public function forceDelete(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('ForceDelete:ProjectGroup');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProjectGroup');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProjectGroup');
    }

    public function replicate(AuthUser $authUser, ProjectGroup $projectGroup): bool
    {
        return $authUser->can('Replicate:ProjectGroup');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProjectGroup');
    }
}
