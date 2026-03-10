<?php

namespace App\Enum\User;

enum AddressEnum:int
{
    case DEFAULT = 0;
    case ACTIVE = 1;
    case INACTIVE = 2;
}
