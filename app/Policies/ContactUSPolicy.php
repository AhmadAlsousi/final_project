<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\ContactUS;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ContactUSPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {

                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_CONTACT_US);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, ContactUS $contactUS): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_CONTACT_US);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
            return false;
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, ContactUS $contactUS): bool
    {
                 if ($user instanceof Admin) {
            return false;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, ContactUS $contactUS): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, ContactUS $contactUS): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, ContactUS $contactUS): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }
}
