<?php

namespace App\Models;

use App\Enum\Status\ContactUS_Enum;
use Illuminate\Database\Eloquent\Model;

class ContactUS extends Model
{
    protected $fillable=['username','phone','message','status'];
    protected $casts=
        [
            'status'=>ContactUS_Enum::class,
        ];
}
