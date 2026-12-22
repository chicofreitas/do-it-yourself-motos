<?php

namespace App\Domain\Workshop\Policies;

use App\Domain\Workshop\Models\Workshop;
use App\Models\User;
use App\Domain\Workshop\Enums\WorkshopMemberStatus;
use Illuminate\Auth\Access\Response;

class WorkshopPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Workshop $workshop): bool
    {
        return false;
    }

    public function viewMembers(User $user, Workshop $workshop): Response
    {
        $exists = $user->workshops()
            ->whereKey($workshop->getKey())
            ->wherePivot(
                'status',
                WorkshopMemberStatus::Active->value
            )
            ->exists();

        if (! $exists) {
            return Response::deny('You are not authorized.');
        }
        
        return Response::allow();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Workshop $workshop): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Workshop $workshop): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Workshop $workshop): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Workshop $workshop): bool
    {
        return false;
    }
}
