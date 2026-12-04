<?php

namespace App\Policies;

use App\Models\Animaux;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnimauxPolicy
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
    public function view(User $user, Animaux $animaux): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MEMBER, User::ROLE_MANAGER], true);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Animaux $animal): bool
    {
        return $animal->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Animaux $animal): bool
    {
        return $this->update($user, $animal);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Animaux $animaux): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Animaux $animaux): bool
    {
        return false;
    }
}
