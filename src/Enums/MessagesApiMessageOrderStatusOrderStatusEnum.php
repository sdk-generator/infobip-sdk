<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the order.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageOrderStatusOrderStatus
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.OrderStatus
 */
enum MessagesApiMessageOrderStatusOrderStatusEnum: string
{
    case CANCELED = 'CANCELED';
    case COMPLETED = 'COMPLETED';
    case PARTIALLYSHIPPED = 'PARTIALLY_SHIPPED';
    case PENDING = 'PENDING';
    case PROCESSING = 'PROCESSING';
    case SHIPPED = 'SHIPPED';
}
