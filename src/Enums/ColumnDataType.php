<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ColumnDataType: string
{
    case BOOLEAN = 'BOOLEAN';
    case DATETIME = 'DATE_TIME';
    case INTEGER = 'INTEGER';
    case NUMBER = 'NUMBER';
    case STRINGModel = 'STRING';
}
