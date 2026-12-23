<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OccurrenceConditionOperation: string
{
    case GREATEROREQUAL = 'GREATER_OR_EQUAL';
    case GREATERTHAN = 'GREATER_THAN';
    case IS = 'IS';
    case LESSOREQUAL = 'LESS_OR_EQUAL';
    case LESSTHAN = 'LESS_THAN';
}
