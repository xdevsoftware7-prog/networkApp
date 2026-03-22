<?php

namespace App\Policies;

use App\Models\Profile;
use App\Models\Publication;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class PublicationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Profile $profile, Publication $publication): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Profile $profile, Publication $publication): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Profile $profile, Publication $publication): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Profile $profile, Publication $publication): bool
    {
        if ($profile->id === $publication->profile->id || $profile->role === 'admin') {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Profile $profile, Publication $publication): bool
    {

        return $profile->id === $publication->profile->id || $profile->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Profile $profile, Publication $publication): bool
    {
        return $profile->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Profile $profile, Publication $publication): bool
    {
        return $profile->role === 'admin';
    }
    public function showHistoriquePublications(Profile $profile)
    {
        return $profile->role === 'admin';
    }
}
