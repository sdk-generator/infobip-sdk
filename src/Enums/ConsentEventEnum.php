<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Subscription event type.
 *
 * Used by:
 * - cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77.ConsentEvent
 */
enum ConsentEventEnum: string
{
    case SUBSCRIBE = 'SUBSCRIBE';
    case UNSUBSCRIBE = 'UNSUBSCRIBE';
}
