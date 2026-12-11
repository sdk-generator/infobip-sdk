<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * HTTP status code.
 *
 * Used by:
 * - Errors.Status400.Status
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus400.Status
 */
enum ErrorsStatus400Enum: int
{
    case Value400 = 400;
}
