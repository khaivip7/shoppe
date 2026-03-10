<?php

namespace App\Enum\Inventory;

enum InventoryReferenceType: int
{
    case ORDER = 0;
    case RETURN = 1;
    case MANUAL = 2;
}
