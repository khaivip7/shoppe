<?php

namespace App\Enum\Order;

enum OrderStatus: int
{
    case PENDING = 0;
    case PROCESSING = 1;
    case SHIPPED = 2;
    case DELIVERED = 3;
    case CANCELLED = 4;
    case FAILED = 5;
}
