<?php

namespace App\Enum\Status\Tag;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\App;

enum TagEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';

}
