<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Status400.Code
 */
enum ErrorsStatus400Enum: string
{
    case INVALIDARGUMENT = 'INVALID_ARGUMENT';
}
