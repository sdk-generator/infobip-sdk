<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventFieldType: string
{
    case Boolean = 'Boolean';
    case DateTime = 'DateTime';
    case Decimal = 'Decimal';
    case ListModel = 'List';
    case Numeric = 'Numeric';
    case StringModel = 'String';
}
