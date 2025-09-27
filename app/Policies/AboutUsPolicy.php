<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\AboutUs;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AboutUsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_ABOUT);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, AboutUs $aboutUs): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_ABOUT);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_ABOUT);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, AboutUs $aboutUs): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_ABOUT);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, AboutUs $aboutUs): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_ABOUT);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, AboutUs $aboutUs): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, AboutUs $aboutUs): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_ABOUT);
        }
        return false;
    }
}
