<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case pending = 'pending';
    case shipped = 'shipped';
    case delivered = 'delivered';
    case canceled = 'canceled';
}
