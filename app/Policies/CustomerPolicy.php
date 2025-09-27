<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CustomerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {

                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_CUSTOMER);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, Customer $customer): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_CUSTOMER);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_CUSTOMER);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, Customer $customer): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_CUSTOMER);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, Customer $customer): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_CUSTOMER);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, Customer $customer): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, Customer $customer): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }
}
