<?php

namespace App\Enum\Status;

enum ServiceProviderEnum:string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Expired = 'expired';
}
