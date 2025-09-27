<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TagPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_TAG);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, Tag $tag): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_TAG);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_TAG);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, Tag $tag): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_TAG);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, Tag $tag): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_TAG);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Tag $tag): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Tag $tag): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_TAG);
        }
        return false;
    }
}
