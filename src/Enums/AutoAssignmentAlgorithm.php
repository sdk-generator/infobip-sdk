<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AutoAssignmentAlgorithm: string
{
    case LOADBALANCING = 'LOAD_BALANCING';
    case PERFORMANCEBASED = 'PERFORMANCE_BASED';
    case ROUNDROBIN = 'ROUND_ROBIN';
}
