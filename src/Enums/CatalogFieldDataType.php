<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CatalogFieldDataType: string
{
    case BOOLEAN = 'BOOLEAN';
    case DATE = 'DATE';
    case DATETIME = 'DATE_TIME';
    case DECIMAL = 'DECIMAL';
    case INTEGER = 'INTEGER';
    case TEXT = 'TEXT';
    case TIME = 'TIME';
}
