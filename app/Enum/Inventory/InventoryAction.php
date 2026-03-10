<?php

namespace App\Enum\Inventory;

enum InventoryAction: int
{
    case IN = 0;
    case OUT = 1;
    case ADJUSTMENT = 2;
    case RETURN = 3;
}
