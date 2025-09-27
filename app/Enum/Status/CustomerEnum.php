<?php

namespace App\Enum\Status;

enum CustomerEnum:string
{
    case Active = 'active';

    case InaActive = 'inactive';
    case Suspended= 'suspended';
}
