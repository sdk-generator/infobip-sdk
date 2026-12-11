<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus400.Code
 */
enum PostStatus400Enum: string
{
    case INVALIDARGUMENT = 'INVALID_ARGUMENT';
    case OUTOFRANGE = 'OUT_OF_RANGE';
}
