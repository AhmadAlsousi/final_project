<?php

namespace App\Enum;

enum GuardEnum : string
{
    case Admin = 'admin';
    case Customer = 'customer';
    case Supervisor = 'supervisor';

public function guard_name(): string
{
    return match ($this) {
        self::Admin => 'admin',
        self::Customer => 'customer',
        self::Supervisor => 'supervisor',
    };
}
}
