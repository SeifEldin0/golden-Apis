<?php

namespace App\Enums;

enum OrderStatus:string
{
    case Pending = 'pending';

    case Preparing = 'preparing';

    case Delivered = 'delivered';

    case Cancelled = 'cancelled';
}