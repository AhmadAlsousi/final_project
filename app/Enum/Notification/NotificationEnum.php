<?php

namespace App\Enum\Notification;

enum NotificationEnum :string
{
    case ALL="All";
    case Specific_User="Specific User";
}
