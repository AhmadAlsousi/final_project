<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OfferPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_OFFER);
        }
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, Offer $offer): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_OFFER);
        }
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_OFFER);
        }
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, Offer $offer): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_OFFER);
        }
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, Offer $offer): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_OFFER);
        }
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, Offer $offer): bool
    {
        return false
;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, Offer $offer): bool
    {
        return false
;
    }
}
