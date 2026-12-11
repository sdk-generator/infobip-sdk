<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Status500.Code
 * - Errors.Status500Variant2.Code
 */
enum ErrorsStatus500Enum: string
{
    case INTERNAL = 'INTERNAL';
}
