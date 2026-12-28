<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PayloadOperator: string
{
    case CONModel = 'CON';
    case EQ = 'EQ';
    case EW = 'EW';
    case GT = 'GT';
    case GTE = 'GTE';
    case LT = 'LT';
    case LTE = 'LTE';
    case NE = 'NE';
    case SW = 'SW';
}
