<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Data type of the values related to a given column. The available data types are:
 * * `STRING` - type used for string values.
 * * `INTEGER` - type used for integral numbers.
 * * `NUMBER` - type used for floating point numbers.
 * * `BOOLEAN` - type used for boolean values.
 * * `DATE_TIME` - type used to display date and time together (in UTC timezone, formatted as yyyy-MM-ddTHH:mm:ss).
 *
 * Used by:
 * - 99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2.ColumnDataType
 */
enum ColumnDataTypeEnum: string
{
    case BOOLEAN = 'BOOLEAN';
    case DATETIME = 'DATE_TIME';
    case INTEGER = 'INTEGER';
    case NUMBER = 'NUMBER';
    case STRING_ = 'STRING';
}
