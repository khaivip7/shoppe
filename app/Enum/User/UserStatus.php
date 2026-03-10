<?php

namespace App\Enum\User;

enum UserStatus:int
{
    case ACTIVE = 0;
    case BLOCK = 1;
    case DELETE = 2;
}
