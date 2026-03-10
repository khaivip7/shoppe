<?php

namespace App\Enum\Order;

enum OrderReturnStatus: int
{
    case PENDING = 0;
    case APPROVED = 1;
    case REJECTED = 2;
    case COMPLETED = 3;
}
