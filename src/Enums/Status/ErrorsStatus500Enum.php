<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * HTTP status code.
 *
 * Used by:
 * - Errors.Status500.Status
 * - Errors.Status500Variant2.Status
 */
enum ErrorsStatus500Enum: int
{
    case Value500 = 500;
}
