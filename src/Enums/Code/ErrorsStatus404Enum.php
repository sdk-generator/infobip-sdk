<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Status404.Code
 */
enum ErrorsStatus404Enum: string
{
    case NOTFOUND = 'NOT_FOUND';
}
