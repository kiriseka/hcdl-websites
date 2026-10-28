<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ResearchArea;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ResearchAreaPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ResearchArea');
    }

    public function view(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('View:ResearchArea');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ResearchArea');
    }

    public function update(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('Update:ResearchArea');
    }

    public function delete(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('Delete:ResearchArea');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ResearchArea');
    }

    public function restore(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('Restore:ResearchArea');
    }

    public function forceDelete(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('ForceDelete:ResearchArea');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ResearchArea');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ResearchArea');
    }

    public function replicate(AuthUser $authUser, ResearchArea $researchArea): bool
    {
        return $authUser->can('Replicate:ResearchArea');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ResearchArea');
    }
}
