<?php

namespace App\Enum\Permission;

enum StatusEnum:string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
