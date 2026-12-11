<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Status422.Code
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus422.Code
 */
enum ErrorsStatus422Enum: string
{
    case SERVICENOTAPPLICABLE = 'SERVICE_NOT_APPLICABLE';
}
