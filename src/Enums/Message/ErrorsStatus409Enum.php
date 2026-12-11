<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Status409.Message
 */
enum ErrorsStatus409Enum: string
{
    case AnotherRequestIsCreatedForTheSameMSISDN = 'Another request is created for the same MSISDN';
}
