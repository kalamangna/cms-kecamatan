<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\KecamatanPotential;
use Illuminate\Auth\Access\HandlesAuthorization;

class KecamatanPotentialPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KecamatanPotential');
    }

    public function view(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('View:KecamatanPotential');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KecamatanPotential');
    }

    public function update(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('Update:KecamatanPotential');
    }

    public function delete(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('Delete:KecamatanPotential');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KecamatanPotential');
    }

    public function restore(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('Restore:KecamatanPotential');
    }

    public function forceDelete(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('ForceDelete:KecamatanPotential');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KecamatanPotential');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KecamatanPotential');
    }

    public function replicate(AuthUser $authUser, KecamatanPotential $kecamatanPotential): bool
    {
        return $authUser->can('Replicate:KecamatanPotential');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KecamatanPotential');
    }

}