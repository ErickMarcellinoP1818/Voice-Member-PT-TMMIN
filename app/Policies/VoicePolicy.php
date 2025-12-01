<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voice;
use Illuminate\Auth\Access\HandlesAuthorization;

class VoicePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any voices.
     */
    public function viewAny(User $user)
    {
        return true; // Everyone can view the list, but we'll filter results in controller
    }

    /**
     * Determine if the user can view the voice.
     */
    public function view(User $user, Voice $voice)
    {
        // Admin users can view any voice record
        // Regular users can only view their own voice records
        return ($user->isAdmin() || $user->isSuperAdmin()) || $user->id === $voice->id_user;
    }

    /**
     * Determine if the user can create voices.
     */
    public function create(User $user)
    {
        return true; // All authenticated users can create voices
    }

    /**
     * Determine if the user can update the voice.
     */
    public function update(User $user, Voice $voice)
    {
        // Admin users can update any voice record
        // Regular users can only update their own voice records
        return ($user->isAdmin() || $user->isSuperAdmin()) || $user->id === $voice->id_user;
    }

    /**
     * Determine if the user can delete the voice.
     */
    public function delete(User $user, Voice $voice)
    {
        // Super admins can delete any voice record
        // Other roles can only delete their own voice records
        return $user->isSuperAdmin() || $user->id === $voice->id_user;
    }
}