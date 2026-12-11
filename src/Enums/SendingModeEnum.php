<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Mode for sending Zalo messages. `REGULAR` - Zalo messages are sent in the usual manner. `OVER_THE_LIMIT` - Allows OA to send Zalo tag 3 messages exceeding the limit (more expensive). `AUTO` - use `REGULAR` with fallback to `OVER_THE_LIMIT` if needed. Over limit sending mode is not supported for sending messages tagged as CUSTOMER_CARE or TRANSACTION.
 *
 * Used by:
 * - 6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5.ZaloMessageOptions.SendingMode
 */
enum SendingModeEnum: string
{
    case AUTO = 'AUTO';
    case OVERTHELIMIT = 'OVER_THE_LIMIT';
    case REGULAR = 'REGULAR';
}
