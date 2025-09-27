<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubcategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_SUB_CATEGORY);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, Subcategory $subcategory): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_SUB_CATEGORY);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_SUB_CATEGORY);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, Subcategory $subcategory): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_SUB_CATEGORY);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, Subcategory $subcategory): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_SUB_CATEGORY);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, Subcategory $subcategory): bool
    {
        if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, Subcategory $subcategory): bool
    {
        if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_SUB_CATEGORY);
        }
        return false;
    }
}
