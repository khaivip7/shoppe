<?php

namespace App\Enum\Coupon;

enum DiscountType: int
{
    case FIXED = 0;
    case PERCENT = 1;
}
