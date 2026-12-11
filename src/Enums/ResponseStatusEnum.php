<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the response, depending on the data availability
 *
 * Used by:
 * - af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbc.ResponseStatus
 */
enum ResponseStatusEnum: string
{
    case NODATA = 'NO_DATA';
    case OK = 'OK';
}
