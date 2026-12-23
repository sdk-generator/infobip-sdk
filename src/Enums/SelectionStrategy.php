<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SelectionStrategy: string
{
    case FAILOVER = 'FAILOVER';
    case ROUNDROBIN = 'ROUND_ROBIN';
}
