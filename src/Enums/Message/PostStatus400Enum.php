<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus400.Message
 */
enum PostStatus400Enum: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
    case ClientSpecifiedAnInvalidRange = 'Client specified an invalid range.';
}
