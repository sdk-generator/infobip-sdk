<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Status404.Message
 */
enum ErrorsStatus404Enum: string
{
    case NotFound = 'Not found';
}
