<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Strategy for SIP trunk host selection.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.SelectionStrategy
 */
enum SelectionStrategyEnum: string
{
    case FAILOVER = 'FAILOVER';
    case ROUNDROBIN = 'ROUND_ROBIN';
}
