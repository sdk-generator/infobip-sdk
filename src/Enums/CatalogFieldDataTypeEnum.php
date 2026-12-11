<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Field data type. Note: Once created, you cannot change the data type.
 *
 * Used by:
 * - e6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537eb.CatalogFieldDataType
 */
enum CatalogFieldDataTypeEnum: string
{
    case BOOLEAN = 'BOOLEAN';
    case DATE = 'DATE';
    case DATETIME = 'DATE_TIME';
    case DECIMAL = 'DECIMAL';
    case INTEGER = 'INTEGER';
    case TEXT = 'TEXT';
    case TIME = 'TIME';
}
