<?php

namespace App\Enum\Status;

enum CityEnum :string
{
    case Active  = 'active';
    case Inactive = 'inactive';
}
