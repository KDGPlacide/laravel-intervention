<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;

class InterventionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('voir interventions');
    }

    public function view(User $user, Intervention $intervention): bool
    {
        return $user->can('voir interventions')
            && $this->isAdminOwnerOrAssignedTechnician($user, $intervention);
    }

    public function create(User $user): bool
    {
        return $user->can('creer interventions');
    }

    public function update(User $user, Intervention $intervention): bool
    {
        return $user->can('modifier interventions')
            && $this->isAdminOwnerOrAssignedTechnician($user, $intervention);
    }

    public function delete(User $user, Intervention $intervention): bool
    {
        return $user->can('supprimer interventions')
            && (
                $user->hasRole('Administrateur')
                || $intervention->user_id === $user->id
            );
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('Administrateur')
            && $user->can('supprimer interventions');
    }

    private function isAdminOwnerOrAssignedTechnician(
        User $user,
        Intervention $intervention
    ): bool {
        return $user->hasRole('Administrateur')
            || $intervention->user_id === $user->id
            || (
                $user->hasRole('Technicien')
                && $intervention->technicien_id === $user->id
            );
    }
}
