<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\PrivacyPolicy;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PrivacyPolicyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {

                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_PRIVACY);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, PrivacyPolicy $privacyPolicy): bool
    {
                 if ($user instanceof Admin) {
                     return $user->hasPermissionTo(PermissionEnum::VIEW_PRIVACY);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
                     return $user->hasPermissionTo(PermissionEnum::CREATE_PRIVACY);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, PrivacyPolicy $privacyPolicy): bool
    {
                 if ($user instanceof Admin) {
                     return $user->hasPermissionTo(PermissionEnum::UPDATE_PRIVACY);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, PrivacyPolicy $privacyPolicy): bool
    {
                 if ($user instanceof Admin) {
                     return $user->hasPermissionTo(PermissionEnum::DELETE_PRIVACY);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, PrivacyPolicy $privacyPolicy): bool
    {
                 if ($user instanceof Admin) {
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, PrivacyPolicy $privacyPolicy): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }
}
