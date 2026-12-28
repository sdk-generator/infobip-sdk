<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ListItemFieldType: string
{
    case Boolean = 'Boolean';
    case DateTime = 'DateTime';
    case Decimal = 'Decimal';
    case Numeric = 'Numeric';
    case StringModel = 'String';
}
