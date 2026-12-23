<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TimelineConditionOccurred: string
{
    case ALL = 'ALL';
    case FIRST = 'FIRST';
    case LAST = 'LAST';
    case NOT = 'NOT';
}
