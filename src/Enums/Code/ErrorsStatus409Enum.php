<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Status409.Code
 */
enum ErrorsStatus409Enum: string
{
    case CONFLICT = 'CONFLICT';
}
