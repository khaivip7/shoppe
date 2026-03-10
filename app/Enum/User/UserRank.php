<?php

namespace App\Enum\User;

enum UserRank:int
{
    case RANK_DEFAULT = 0 ;
    case RANK_SILVER = 1 ;
    case RANK_GOLD = 2 ;
    case RANK_DIAMOND = 3 ;
}
