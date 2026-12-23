<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageOrderStatusOrderStatus: string
{
    case CANCELED = 'CANCELED';
    case COMPLETED = 'COMPLETED';
    case PARTIALLYSHIPPED = 'PARTIALLY_SHIPPED';
    case PENDING = 'PENDING';
    case PROCESSING = 'PROCESSING';
    case SHIPPED = 'SHIPPED';
}
