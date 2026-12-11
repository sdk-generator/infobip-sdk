<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Status500.Message
 * - Errors.Status500Variant2.Message
 */
enum ErrorsStatus500Enum: string
{
    case ServerError = 'Server error';
}
