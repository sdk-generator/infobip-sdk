<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FactSortField: string
{
    case CREATEDAT = 'CREATED_AT';
    case DESCRIPTION = 'DESCRIPTION';
    case NAME = 'NAME';
    case UPDATEDAT = 'UPDATED_AT';
    case VALUETYPE = 'VALUE_TYPE';
}
