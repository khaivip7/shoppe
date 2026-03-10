<?php

namespace App\Enum\Shipment;

enum ShipmentStatus: int
{
    case PENDING = 0;
    case SHIPPED = 1;
    case IN_TRANSIT = 2;
    case DELIVERED = 3;
    case FAILED = 4;
}
