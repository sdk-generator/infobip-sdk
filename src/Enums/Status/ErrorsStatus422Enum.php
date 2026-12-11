<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * HTTP status code.
 *
 * Used by:
 * - Errors.Status422.Status
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus422.Status
 */
enum ErrorsStatus422Enum: int
{
    case Value422 = 422;
}
