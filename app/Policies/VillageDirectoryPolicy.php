<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\VillageDirectory;
use Illuminate\Auth\Access\HandlesAuthorization;

class VillageDirectoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:VillageDirectory');
    }

    public function view(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('View:VillageDirectory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:VillageDirectory');
    }

    public function update(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('Update:VillageDirectory');
    }

    public function delete(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('Delete:VillageDirectory');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:VillageDirectory');
    }

    public function restore(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('Restore:VillageDirectory');
    }

    public function forceDelete(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('ForceDelete:VillageDirectory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:VillageDirectory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:VillageDirectory');
    }

    public function replicate(AuthUser $authUser, VillageDirectory $villageDirectory): bool
    {
        return $authUser->can('Replicate:VillageDirectory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:VillageDirectory');
    }

}