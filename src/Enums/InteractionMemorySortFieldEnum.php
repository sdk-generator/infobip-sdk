<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Field to sort by. Allowed values: `CREATED_AT`, `UPDATED_AT`. Defaults to `UPDATED_AT`.
 *
 * Used by:
 * - 284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972c.InteractionMemorySortField
 */
enum InteractionMemorySortFieldEnum: string
{
    case CREATEDAT = 'CREATED_AT';
    case UPDATEDAT = 'UPDATED_AT';
}
