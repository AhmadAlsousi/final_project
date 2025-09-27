<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Admin;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_NOTIFICATION);
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view( $user, Notification $notification): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::VIEW_NOTIFICATION);
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create( $user): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::CREATE_NOTIFICATION);
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update( $user, Notification $notification): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::UPDATE_NOTIFICATION);
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete( $user, Notification $notification): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_NOTIFICATION);
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore( $user, Notification $notification): bool
    {
                 if ($user instanceof Admin) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete( $user, Notification $notification): bool
    {
                 if ($user instanceof Admin) {
            return $user->hasPermissionTo(PermissionEnum::DELETE_NOTIFICATION);
        }
        return false;
    }
}
