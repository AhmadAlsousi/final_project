<?php

namespace App\Enum\DataCreate;

enum CategoryDataEnum : string
{
    case Healthcare = 'الرعاية الصحية';
    case Education = 'التعليم';
    case Transportation = 'النقل';
    case Finance = 'المالية';
    case Legal = 'القانونية';
    case Housing = 'السكن';
    case Business = 'الأعمال';

}
