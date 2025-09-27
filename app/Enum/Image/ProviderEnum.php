<?php

namespace App\Enum\Image;

enum ProviderEnum:string
{
    case Service_PROVIDER = 'service';
    case Gallery_Provider = 'gallery-provider';
    ///become_serviceprovider
    case Order_Provider = 'order-provider';

}
