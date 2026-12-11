<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Field to sort by. Allowed values: `NAME`, `DESCRIPTION`, `VALUE_TYPE`, `CREATED_AT`, `UPDATED_AT`. Defaults to `CREATED_AT`.
 *
 * Used by:
 * - 284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972c.FactSortField
 */
enum FactSortFieldEnum: string
{
    case CREATEDAT = 'CREATED_AT';
    case DESCRIPTION = 'DESCRIPTION';
    case NAME = 'NAME';
    case UPDATEDAT = 'UPDATED_AT';
    case VALUETYPE = 'VALUE_TYPE';
}
