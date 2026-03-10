<?php

namespace App\Enum\Notification;

enum NotificationType: int
{
    case ORDER = 0;
    case PROMOTION = 1;
    case MESSAGE = 2;
    case RETURN = 3;
    case CANCELLATION = 4;
    case PAYMENT = 5;
    case SHIPMENT = 6;
}
