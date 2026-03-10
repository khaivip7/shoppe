<?php

namespace App\Enum\Order;

enum OrderCancellationStatus: int
{
    case PENDING = 0;
    case APPROVED = 1;
    case REJECTED = 2;
}
