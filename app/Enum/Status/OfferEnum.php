<?php

namespace App\Enum\Status;

enum OfferEnum:string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case EXPIRED = 'expired';
}
