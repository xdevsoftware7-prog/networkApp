<?php

namespace App\Policies;

use App\Models\Profile;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class ProfilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Profile $profile): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Profile $user, Profile $profile): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Profile $profile): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Profile $user, Profile $profile): bool
    {
        return $user->role === 'admin' || $user->id === $profile->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Profile $user, Profile $profile): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Profile $profile): bool
    {
        return $profile->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Profile $profile): bool
    {
        return $profile->role === 'admin';
    }
    public function showHistoriqueProfiles(Profile $profile)
    {
        return $profile->role === 'admin';
    }
}
