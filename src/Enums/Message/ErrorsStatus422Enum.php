<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Status422.Message
 */
enum ErrorsStatus422Enum: string
{
    case TheServiceIsNotAvailableForTheProvidedIdentifier = 'The service is not available for the provided identifier';
}
